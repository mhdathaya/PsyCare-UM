@extends('Layouts.frontend')

@section('content')


    <!-- Header Start -->
    <div class="container-fluid hero-heade py-5 mb-5" style="background-color: #FFDCDC">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                <h1 class="display-4 mb-3 animated slideInDown"style="font-weight: bold; font-size: 2.5rem;">
    Sistem Skrining Kesehatan Mental dan Edukasi Coping Strategy Mahasiswa Pasca Bencana Menggunakan Skoring Psikometrik
</h1>

<p class="animated slideInDown" style="text-align: justify;">
    Selamat datang di platform skrining kesehatan mental mahasiswa pasca bencana berbasis skoring psikometrik. Sistem ini membantu mengidentifikasi kondisi kesehatan mental serta memberikan edukasi coping strategy yang sesuai berdasarkan hasil skrining.
</p>
                    <a href="/analisis" class="btn btn-primary py-3 px-4 animated slideInDown">Ayo coba</a>
                </div>
                <div class="col-lg-6 animated fadeIn">
                    <img class="img-fluid animated pulse infinite" style="animation-duration: 3s;" src="{{asset('static')}}/img/heromental.png"
                        alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


 <!-- FAQs Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <h1 class="display-6">FAQs</h1>
            <p class="text-primary fs-5 mb-5">Pertanyaan yang Sering Diajukan</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.1s">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Apa itu sistem pakar skrining kesehatan mental pada mahasiswa menggunakan Metode Skoring Psikometrik?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Sistem ini membantu dalam melakukan skrining awal kesehatan mental pada mahasiswa di Unimal dengan menggunakan Metode Skoring Psikometrik. Metode ini menganalisis data berdasarkan berbagai kriteria untuk menentukan kondisi kesehatan mental yang tepat.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Bagaimana cara kerja Metode Skoring Psikometrik dalam sistem ini?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Metode Skoring Psikometrik digunakan untuk menghitung tingkat kepastian diagnosis berdasarkan data yang dimasukkan. Sistem akan menilai kondisi kesehatan mental mahasiswa dengan mempertimbangkan berbagai faktor, seperti gejala yang terdeteksi dan hasil analisis yang diperoleh.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.3s">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Apakah saya bisa memilih kriteria yang sesuai dengan kondisi mahasiswa saya?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Ya. Anda dapat memilih kriteria yang lebih relevan berdasarkan kondisi mahasiswa, seperti tingkat kecemasan, stres, atau gejala lainnya, sehingga analisis sistem menjadi lebih tepat.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Dari mana data untuk skrining kesehatan mental diperoleh?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Data dikumpulkan dari berbagai sumber yang relevan, termasuk survei kesehatan mental, kuesioner, dan wawancara dengan mahasiswa serta tenaga medis yang berkompeten. Semua data ini digunakan untuk menghasilkan skrining yang akurat.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.5s">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Apakah hasil skrining bisa berubah?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Ya. Hasil skrining bisa berubah sesuai dengan data yang dimasukkan dan perubahan dalam kondisi kesehatan mental mahasiswa. Skrining akan menyesuaikan dengan gejala yang muncul dan faktor lain yang relevan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FAQs End -->

@endsection