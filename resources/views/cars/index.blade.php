<?php
<a href="{{ route('language.switch', 'lt') }}">LT</a>
<a href="{{ route('language.switch', 'en') }}">EN</a>

<h1>{{ __('messages.cars') }}</h1>

<table border="1">
    <tr>
        <th>{{ __('messages.reg_number') }}</th>
        <th>{{ __('messages.brand') }}</th>
        <th>{{ __('messages.model') }}</th>
        <th>{{ __('messages.owner') }}</th>
    </tr>

    @foreach($cars as $car)
        <tr>
            <td>{{ $car->reg_number }}</td>
            <td>{{ $car->brand }}</td>
            <td>{{ $car->model }}</td>
            <td>{{ $car->owner->name }}</td>
        </tr>
    @endforeach
</table>
