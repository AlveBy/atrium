{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{-- The form as the editor draws it: the page of the form, with the form held in memory. --}}
@extends($layout, ['metaTitle' => $form->name])

@section('content')
    <h1>{{ $form->name }}</h1>

    <x-atrium-forms::form :code="$form->code" :record="$form" editing ajax />
@endsection
