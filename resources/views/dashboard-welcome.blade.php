@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row mb-4">

        <div class="col-md-12">

            <h1 class="page_heading">Dashboard</h1>

        </div>

    </div>

    <div class="row">

        <div class="col-md-12">

            <div class="card">

                <div class="card-body py-5 text-center">

                    <i class="fas fa-tachometer-alt fa-3x mb-3"
                       style="color: #6b51df;"></i>

                    <h3>
                        Welcome, {{ auth()->user()->name ?? auth()->user()->username }}
                    </h3>

                    <p class="text-muted mb-0">

                        Welcome to Sortiq Solutions Management System.
                        Select an option from the sidebar to continue.

                    </p>
                    

                </div>

            </div>

        </div>

    </div>

</div>

@endsection