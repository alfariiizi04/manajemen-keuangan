@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h2 class="text-2xl font-bold">Dashboard</h2>
<p class="text-slate-600">Selamat datang, {{ auth()->user()->name }}. Ringkasan gaji dibuat pada tahap 4.</p>
@endsection
