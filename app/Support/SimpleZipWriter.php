<?php

namespace App\Support;

use RuntimeException;

/**
 * Minimal zip writer in plain PHP, so Excel export does not depend on the
 * optional "zip" extension. It has the same three calls as ZipArchive that
 * SimpleXlsx needs: addFromString(), addFile() and close().
 *
 * Entries are compressed with raw deflate when PHP's zlib is available
 * (it is in standard PHP builds) and stored uncompressed otherwise.
 * Files are read in chunks, so a big sheet does not need to fit in memory.
 */
class SimpleZipWriter
{
    /** @var array<string, array{type:string, value:string}> */
    private array $entries = [];

    public function __construct(private string $path)
    {
    }

    public function addFromString(string $name, string $data): void
    {
        $this->entries[$name] = ['type' => 'string', 'value' => $data];
    }

    public function addFile(string $file, string $name): void
    {
        $this->entries[$name] = ['type' => 'file', 'value' => $file];
    }

    public function close(): void
    {
        $zip = @fopen($this->path, 'wb');
        if ($zip === false) {
            throw new RuntimeException('Could not create the Excel file.');
        }

        $canDeflate = function_exists('deflate_init');
        $central = '';
        $offset = 0;

        foreach ($this->entries as $name => $entry) {
            if ($entry['type'] === 'string') {
                $in = fopen('php://temp', 'r+b');
                fwrite($in, $entry['value']);
                rewind($in);
            } else {
                $in = fopen($entry['value'], 'rb');
                if ($in === false) {
                    fclose($zip);
                    throw new RuntimeException('Could not read a part of the Excel file.');
                }
            }

            $crc   = hash_init('crc32b');
            $usize = 0;
            $tmp   = fopen('php://temp/maxmemory:8388608', 'r+b'); // goes to disk above 8 MB
            $ctx   = $canDeflate ? deflate_init(ZLIB_ENCODING_RAW, ['level' => 6]) : null;

            while (!feof($in)) {
                $chunk = fread($in, 65536);
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $usize += strlen($chunk);
                hash_update($crc, $chunk);
                fwrite($tmp, $ctx ? deflate_add($ctx, $chunk, ZLIB_NO_FLUSH) : $chunk);
            }
            if ($ctx) {
                fwrite($tmp, deflate_add($ctx, '', ZLIB_FINISH));
            }
            fclose($in);

            $csize  = ftell($tmp);
            $crcInt = hexdec(hash_final($crc));
            $method = $ctx ? 8 : 0; // 8 = deflate, 0 = stored
            rewind($tmp);

            // 33 = 1980-01-01, the zip "no date" value
            $local = pack('VvvvvvVVVvv', 0x04034b50, 20, 0, $method, 0, 33, $crcInt, $csize, $usize, strlen($name), 0) . $name;
            fwrite($zip, $local);
            stream_copy_to_stream($tmp, $zip);
            fclose($tmp);

            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, $method, 0, 33, $crcInt, $csize, $usize,
                strlen($name), 0, 0, 0, 0, 0, $offset) . $name;
            $offset += strlen($local) + $csize;
        }

        $count = count($this->entries);
        fwrite($zip, $central);
        fwrite($zip, pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($central), $offset, 0));
        fclose($zip);
    }
}
