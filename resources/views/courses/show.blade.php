@extends('layouts.app')

@section('title', $course['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h1>{{ $course['name'] }}</h1>
            <p>رقم الدورة: {{ $course['id'] }}</p>
            <p>المدرب: {{ $course['instructor'] }}</p>
            <p>السعر: {{ $course['price'] }}$</p>

            <a class="btn btn-secondary" href="{{ route('courses.index') }}">رجوع إلى القائمة</a>
        </div>
    </div>
@endsection
