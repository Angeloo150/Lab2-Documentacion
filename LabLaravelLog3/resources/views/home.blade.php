@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    {{ __('Dashboard') }}
                </div>

                <div class="card-body">

                    {{-- Mensaje de estado --}}
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Mensaje principal --}}
                    <h5>{{ __('You are logged in!') }}</h5>

                    {{-- BOTÓN DE LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            Cerrar sesión
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection