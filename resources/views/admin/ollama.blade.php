@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Asisten AI (Ollama - Phi)</h2>
    <form method="POST" action="{{ route('admin.ollama.ask') }}">
        @csrf
        <div class="form-group">
            <label for="prompt">Pertanyaan:</label>
            <textarea name="prompt" class="form-control" required>{{ old('prompt') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Kirim</button>
    </form>

    @isset($answer)
        <hr>
        <h4>Jawaban AI:</h4>
        <div class="alert alert-success">
            {{ $answer }}
        </div>
    @endisset
</div>
@endsection
