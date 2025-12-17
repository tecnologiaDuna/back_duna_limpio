 @extends('layouts.layout')

 @section('content')
@csrf
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Inicio</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
    <div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>

    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-4">
                
            </div>
            <div class="col-lg-4">
                <img src="https://dunasas.com/Imagenes/Sistema/somos1.png" class="h-16 w-auto text-gray-800 sm:h-20">
            </div>
            <div class="col-lg-4">

            </div>
        </div>
    </div>
    </div>
</section>
<div class="antialiased">
<div class="relative flex items-top justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center sm:pt-0">
            @if (Route::has('login'))
                <div class="hidden fixed top-0 right-0 px-6 py-4 sm:block">
                    @auth
                        <a href="{{ url('/admin') }}" class="text-sm text-gray-600 underline">Inicio</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 underline">Ingresar</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-600 underline">Registrarse</a>
                        @endif
                    @endauth
                </div>
            @endif

            </div>
        </div>
@endsection

@section('titulo','Duna | Inicio')