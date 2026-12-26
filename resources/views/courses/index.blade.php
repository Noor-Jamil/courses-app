@extends('layouts.app')

@section('title', 'الدورات')

@section('content')
    <h1 class="mb-4">الدورات</h1>

    <div class="row">
        @forelse ($courses as $course)
            <div class="col-md-4 mb-3">
                <div @class(['card h-100', 'border-primary border-3' => $loop->first])>
                    <div class="card-body">
                        <h5>{{ $loop->iteration }}. {{ $course['name'] }}</h5>
                        <p>السعر: {{ $course['price'] }}$</p>

                        @if ($course['price'] < 50)
                            <p><span class="badge bg-success">عرض خاص</span></p>
                        @endif

                        <a class="btn btn-primary" href="{{ route('courses.show', $course['id']) }}">التفاصيل</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="alert alert-warning">لا يوجد عناصر حالياً</p>
        @endforelse
    </div>
@endsection