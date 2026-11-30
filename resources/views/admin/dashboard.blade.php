@extends('layouts.admin')

@section('titulo', 'Dashboard')

@section('contenido')
    <div class="row">
        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-primary mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">L 125,400.00</div>
                    <div>Ventas totales</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-info mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">L 1,850.00</div>
                    <div>Ticket promedio</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-success mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">68</div>
                    <div>Prendas vendidas</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-warning mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">142</div>
                    <div>Prendas disponibles</div>
                </div>
            </div>
        </div>
    </div>

@endsection