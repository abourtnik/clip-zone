@use('App\Filters\Forms\SearchFiltersForm')

@extends('layouts.default')

@section('title', $search ?? 'Search')

@section('content')
    <div class="p-4">
        {!! form(FormBuilder::create(SearchFiltersForm::class)) !!}
        <hr />
        @if ($search)
            <div class="fw-bold mb-4 text-end">{{ trans_choice('results', $results->total()) }}</div>
        @endif
        <div class="row">
            <div class="col-xl-10 offset-xl-1 col-12">
                @if ($search && $results->total())
                    @foreach ($results as $result)
                        @include('search.'.$result->type, [$result->type => $result])
                    @endforeach
                    {{ $results->links() }}
                @else
                    <div class="d-flex justify-content-center align-items-center h-100">
                        <div class="bg-light w-100 border p-4 text-center">
                            <h2 class="text-break">
                                {{ __('No results found') }} {{ $search ? __('for'). ' "' . $search . '"' : '' }}
                            </h2>
                            <div class="text-muted">{{ __('Try different keywords or remove search filters') }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
