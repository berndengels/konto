@extends('layouts.default')

@section('title', 'Recipient: ' . $recipient->name)
@section('content')
    <div>
        @if(isset($error))
            <h3 class="text-danger">{{ $error }}</h3>
        @endif
        <x-form :action="route('recipients.update', $recipient)" method="post">
            @bind($recipient)
            <x-form-input name="name" label="Name" required />
            <x-form-input name="kontonummer" label="Kontonummer" required />
            <x-form-checkbox name="fixed_income" label="Fixe Einnahme" />
            <x-form-checkbox name="fixed_expense" label="Fixe Ausgabe" />
            @endbind
            <x-form-input type="submit" name="senden" value="senden" />
        </x-form>
    </div>
@endsection
