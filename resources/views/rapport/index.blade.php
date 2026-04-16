@extends('layout.app')

@section('content')
<h2>📊 Rapports</h2>

<div class="row">
    <div class="col-md-4">
        <a href="/rapports/ventes" class="btn btn-primary w-100">📈 Ventes</a>
    </div>

    <div class="col-md-4">
        <a href="/rapports/credits" class="btn btn-warning w-100">💳 Crédits</a>
    </div>
</div>
@endsection