@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Profil Mahasiswa</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <div class="mb-3">
                <img src="{{ asset($mahasiswa->foto) }}" alt="Foto Profil" class="img-thumbnail rounded-circle" width="150">
            </div>
            <tbody>
                <tr>
                    <th style="width:30%">Nama</th>
                    <td>{{ $mahasiswa->nama }}</td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td>{{ $mahasiswa->nim }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $mahasiswa->email }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $mahasiswa->jurusan }}</td>
                </tr>
                <tr>
                    <th>Fakultas</th>
                    <td>{{ $mahasiswa->fakultas }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
