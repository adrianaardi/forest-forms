<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kemaskini Kursus - Katalog Kursus</title>
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => $kursus->tajuk, 'url' => route('kursus.show', $kursus)], ['label' => 'Kemaskini']]" />

<div class="pg-body">
    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('kursus.subadmin._form', ['formAction' => route('kursus.subadmin.update', $kursus), 'kursus' => $kursus])
</div>

<x-footer />
</body>
</html>
