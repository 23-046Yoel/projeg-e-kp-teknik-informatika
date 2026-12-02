@extends('layouts.app')
@section('title', 'Cek QR Dokumen — Portal e-KP UTM')
@section('heading', 'Cek Keaslian QR Dokumen Digital')
@section('subheading', 'Verifikasi resmi keaslian Surat Pengantar, Berita Acara KP-5, Pengesahan, e-Dossier, dan e-Kuitansi KP-7')

@section('content')
  @include('documents.partials.verify_qr_content')
@endsection
