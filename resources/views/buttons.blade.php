@extends('partials.layout')

@section('title', 'Buttons')

@section('content')
    <h1 class="mb-4 text-3xl font-semibold">Buttons</h1>

    <button
        type="button"
        class="rounded-md border border-[#0d6efd] bg-[#0d6efd] px-3 py-1.5 text-base leading-normal text-white active:border-[#0a53be] active:bg-[#0a58ca] hover:border-[#0a58ca] hover:bg-[#0b5ed7]" 
    >
        Primary
    </button>

    <button
        type="button"
        disabled
        class="ml-2 rounded-md border border-[#0d6efd] bg-[#0d6efd] px-3 py-1.5 text-base leading-normal text-white opacity-[0.65]"
    >
        Disabled
    </button>

    <button type="button" class="btn btn-neutral ml-2">DaisyUI</button>
@endsection