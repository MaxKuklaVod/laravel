@extends('layouts.app')

@section('content')
    <h2>Все полученные данные</h2>

    @if (empty($formData))
        <p>Пока нет ни одной записи.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Сообщение</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($formData as $data)
                    <tr>
                        <td>{{ $data['name'] ?? 'N/A' }}</td>
                        <td>{{ $data['email'] ?? 'N/A' }}</td>
                        <td>{{ $data['message'] ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection