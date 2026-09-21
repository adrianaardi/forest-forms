@if($status === 'pending_supervisor')
    <span class="badge badge-pending">Menunggu Semakan Penyelia</span>
@elseif($status === 'pending_hod')
    <span class="badge badge-progress">Menunggu HOD</span>
@elseif($status === 'pending_hod2')
    <span class="badge badge-progress">Menunggu HOD2</span>
@elseif($status === 'pending_kursusadmin')
    <span class="badge badge-progress">Menunggu Unit Training</span>
@elseif($status === 'approved')
    <span class="badge badge-done">Diluluskan</span>
@elseif($status === 'rejected')
    <span class="badge badge-rejected">Ditolak</span>
@else
    <span class="badge badge-kiv">{{ $status }}</span>
@endif