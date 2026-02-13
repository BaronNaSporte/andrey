@extends('layouts.app')

@section('meta_title', 'Фермерское хозяйство «Золотое Поле»')
@section('meta_description', 'Производство и поставка зерновых культур для переработчиков и трейдеров. Прозрачный контроль качества и стабильные объемы.')

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.crops')
    @include('sections.process')
    @include('sections.infrastructure')
    @include('sections.quality')
    @include('sections.sustainability')
    @include('sections.partners')
    @include('sections.faq')
    @include('sections.contact')
@endsection
