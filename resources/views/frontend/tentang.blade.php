@extends('Layouts.frontend')

@section('content')
<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid" src="{{asset('static')}}/img/tentangmental.png" alt="">
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <h1 class="display-6">Tentang Kami</h1>
                    <p class="text-primary fs-5 mb-4">Sistem pakar skrining kesehatan mental untuk mahasiswa!</p>
                    <p>
                        Kami adalah platform cerdas yang membantu melakukan **penyaringan** awal kesehatan mental pada mahasiswa di Unimal menggunakan metode <strong>PsyCare UM</strong>. Dengan mengolah data berdasarkan kriteria seperti gejala kesehatan mental, usia, dan faktor lingkungan, kami dapat memberikan analisis yang lebih tepat dan relevan.
                    </p>
                    <p>
                        Sistem ini memungkinkan pengguna untuk memasukkan data pribadi yang relevan, dan menganalisis hasilnya untuk memberikan gambaran tentang kondisi kesehatan mental mahasiswa secara objektif dan terpercaya. Tujuan kami adalah memberikan solusi berbasis ilmiah yang mendukung kesehatan mental mahasiswa secara efektif.
                    </p>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa fa-check bg-light text-primary btn-sm-square rounded-circle me-3 fw-bold"></i>
                        <span>Penyaringan Kesehatan Mental Berdasarkan Kriteria Relevan</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa fa-check bg-light text-primary btn-sm-square rounded-circle me-3 fw-bold"></i>
                        <span>Berbasis Metode Skoring Psikometrik</span>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <i class="fa fa-check bg-light text-primary btn-sm-square rounded-circle me-3 fw-bold"></i>
                        <span>Dapat Disesuaikan untuk Kebutuhan Pribadi Pengguna</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

@endsection

