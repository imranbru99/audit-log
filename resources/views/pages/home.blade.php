@extends('layouts.app')

@section('title', 'Auditline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Auditline</h1>
        <p>Auditline records who changed what, when, and the before-and-after in one line.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Audit</a>
        </div>
        <ul><li><strong>Who</strong> — stored on each Audit Log record.</li><li><strong>What</strong> — stored on each Audit Log record.</li><li><strong>When</strong> — stored on each Audit Log record.</li><li><strong>Change</strong> — stored on each Audit Log record.</li></ul>
    </div>
</section>
@endsection
