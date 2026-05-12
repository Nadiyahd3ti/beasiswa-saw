@extends('layouts.admin')

@section('title', 'Tanya AI')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Tanya AI (Ollama)</h3>

    <form method="POST" action="{{ route('admin.ask-ai') }}">
        @csrf
        <div class="mb-3">
            <label for="prompt" class="form-label">Pertanyaan Anda</label>
            <input type="text" class="form-control" id="prompt" name="prompt" required>
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>

    @if(isset($response))
        <hr>
        <h5>Jawaban:</h5>
        <div class="alert alert-success">
            {{ $response }}
        </div>
    @endif
</div>
@endsection
