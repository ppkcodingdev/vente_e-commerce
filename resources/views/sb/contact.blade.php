@extends('base')

@section('title')
    Contact | Sbusiness
@endsection

@section('content')
    @include('sb/components/top_page', [
        'title' => 'Contactez-nous',
    ])
    <style>
        .success-card {
            background: #ffffff;
            border-bottom: 10px solid #d43636;
            border-left: 10px solid #d43636;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 25px;
            text-align: center;
            animation: fadeIn .5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <div class="container">

        <div class="main_content py-5">



            @if (session('success'))
                <div class="success-card mb-4">
                    <i class="fa-solid fa-circle-check text-success fs-1"></i>

                    <h3 class="mt-3">
                        Message envoyé avec succès
                    </h3>

                    <p class="text-muted">
                        Votre demande a bien été enregistrée.
                        Nous vous répondrons dans les meilleurs délais.
                    </p>
                </div>
            @endif

            <div class="row g-4 mb-5">

                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="linearicons-map2"></i>
                        </div>

                        <h5>Adresse</h5>

                        <p>
                            Votre adresse physique ici<br>
                            Tshikapa, RDC
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="linearicons-envelope-open"></i>
                        </div>

                        <h5>Email</h5>

                        <a href="mailto:contact@sbusiness.com">
                            contact@sbusiness.com
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="linearicons-tablet2"></i>
                        </div>

                        <h5>Téléphone</h5>

                        <p>
                            +243 XXX XXX XXX
                        </p>
                    </div>
                </div>

            </div>

            <div class="row justify-content-center">

                <div class="col-lg-10">

                    <div class="contact-form-card">

                        <div class="text-center mb-4">

                            <h2 class="fw-bold">
                                Envoyez-nous un message
                            </h2>

                            <p class="text-muted">
                                Une question concernant un produit, une commande ou un service ?
                                Notre équipe vous répondra dans les meilleurs délais.
                            </p>

                        </div>

                        @include('contacts.contactFrontForm')

                    </div>

                </div>

            </div>

        </div>
        ```

    </div>

    <style>
        .contact-card {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
            transition: .3s;
            height: 100%;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .contact-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: rgba(212, 175, 55, .12);
            color: #d4af37;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .contact-card h5 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .contact-card p,
        .contact-card a {
            color: #6c757d;
            margin-bottom: 0;
        }

        .contact-form-card {
            background: #fff;
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .08);
        }

        .alert-success {
            font-weight: 500;
        }

        @media(max-width:768px) {

            .contact-form-card {
                padding: 25px;
            }

        }
    </style>
@endsection
