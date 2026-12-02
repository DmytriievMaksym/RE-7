@extends('layouts.app')

@section('title', 'Таблиця затверджених моделей — Scale Models Expo')

@section('content')
    <div class="container py-4">

        {{-- Верхня панель --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1 text-uppercase tracking-wide">
                    <i class="bi bi-collection-fill text-warning me-2"></i>Затверджені моделі
                </h2>
                <p class="text-secondary small mb-0">
                    Реєстр зареєстрованих моделей
                </p>
            </div>
            @can('create',ScaleModel::class)
            <a href="{{ route('model.create') }}" class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-3 shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Додати модель
            </a>
            @endcan
        </div>


        {{--Фільтри--}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-3 bg-white">
                <form method="GET" action="{{ route('model.index') }}" id="filterForm" onchange="this.submit()">
                    <div class="row g-3">
                        {{-- Назвою моделі --}}
                        <div class="col-md-4">
                            <label for="name" class="form-label fw-semibold text-secondary small text-uppercase">
                                Назва моделі
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-secondary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control border-start-0"
                                       placeholder="Пошук за назвою..."
                                       value="{{ request('name') }}">
                            </div>
                        </div>

                        {{-- Ім'я автора --}}
                        <div class="col-md-4">
                            <label for="authorName" class="form-label fw-semibold text-secondary small text-uppercase">
                                Пошук за автором
                            </label>
                            <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-secondary">
                            <i class="bi bi-person"></i>
                        </span>
                                <input type="text"
                                       name="authorName"
                                       id="authorName"
                                       class="form-control border-start-0"
                                       placeholder="Введіть ім'я автора..."
                                       value="{{ request('authorName') }}">
                            </div>
                        </div>

                        {{-- Id авторів --}}
                        <div class="col-md-4">
                            <label for="authorFilter" class="form-label fw-semibold text-secondary small text-uppercase">
                                Автор
                            </label>
                            <select name="author_id" id="authorFilter" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Всі автори</option>
                                @foreach($authors as $id => $name)
                                    <option value="{{ $id }}" @selected((string) request('author_id') === (string) $id)>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Масштаб --}}
                        <div class="col-md-3">
                            <label for="scaleFilter" class="form-label fw-semibold text-secondary small text-uppercase">
                                Масштаб
                            </label>
                            <select name="scale" id="scaleFilter" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Всі масштаби</option>
                                @foreach($scales as $scaleOption)
                                    <option value="{{ $scaleOption }}" @selected(request('scale') === $scaleOption)>
                                        {{ $scaleOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Номінації та категорії --}}
                        <div class="col-md-6">
                            <label for="nominations-filter" class="form-label fw-semibold text-secondary small text-uppercase">
                                Номінації та категорії
                            </label>
                            @php
                                $selectedNominations = (array) (request('nominations') ?? request('categories') ?? []);
                            @endphp
                            <select id="nominations-filter" name="nominations[]" multiple>
                                @foreach($nominations as $nomination)
                                    <option value="{{ $nomination->key }}"
                                            data-description="{{ $nomination->description }}"
                                            data-count="{{ $nomination->models_count ?? 0 }}"
                                        @selected(in_array($nomination->key, $selectedNominations))>
                                        {{ $nomination->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Сортування --}}
                        <div class="col-md-3">
                            <label for="sortSelect" class="form-label fw-semibold text-secondary small text-uppercase">
                                Сортування
                            </label>
                            <select name="sort" id="sortSelect" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">За замовчуванням (ID)</option>
                                <option value="name" @selected(request('sort') === 'name')>Назва (А → Я)</option>
                                <option value="-name" @selected(request('sort') === '-name')>Назва (Я → А)</option>
                                <option value="author_id" @selected(request('sort') === 'author_id')>ID автора (зрост.)</option>
                                <option value="-author_id" @selected(request('sort') === '-author_id')>ID автора (спад.)</option>
                                <option value="scale" @selected(request('sort') === 'scale')>Масштаб (зрост.)</option>
                                <option value="-scale" @selected(request('sort') === '-scale')>Масштаб (спад.)</option>
                                <option value="-nominations_count" @selected(request('sort') === '-nominations_count')>К-сть номінацій (більше → менше)</option>
                                <option value="nominations_count" @selected(request('sort') === 'nominations_count')>К-сть номінацій (менше → більше)</option>
                            </select>
                        </div>

                        @if(request()->anyFilled(['name', 'authorName', 'author_id', 'scale', 'nominations', 'sort']))
                            <div class="col-12 d-flex justify-content-end pt-2 border-top">
                                <a href="{{ route('model.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-x-circle me-1"></i>Скинути фільтри
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-uppercase small text-light">Список моделей</span>
                <span class="badge bg-warning text-dark px-3 py-1 fw-bold rounded-pill">
                Усього: {{ $models->total()}}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                    <tr class="text-secondary small text-uppercase">
                        <th scope="col" class="ps-4" style="width: 70px;">ID</th>
                        <th scope="col">Назва / Прототип</th>
                        <th scope="col" style="width: 110px;">Масштаб</th>
                        <th scope="col">Номінації та категорії</th>
                        <th scope="col" style="width: 140px;">ID автора</th>
                        <th scope="col" class="text-end pe-4" style="width: 60px;"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($models as $model)
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">
                                #{{ $model->id }}
                            </td>

                            <td>
                                <a href="{{ route('model.show', $model) }}" class="text-decoration-none fw-bold text-dark hover-warning">
                                    {{ $model->name }}
                                </a>
                            </td>

                            <td>
                                <span class="badge bg-secondary-subtle text-dark border px-2 py-1 rounded-2">
                                    {{ $model->scale }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($model->nominations as $nomination)
                                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill small">
                                            <i class="bi bi-tag text-warning me-1"></i>{{ $nomination->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1">
                                    <i class="bi bi-person me-1"></i>{{ $model->author_id }}
                                </span>
                            </td>

                            <td class="text-end pe-4">
                                @can('update',$model)
                                <a href="{{ route('model.edit', $model) }}" class="btn btn-sm btn-outline-warning text-dark px-2 py-1 rounded-2 shadow-sm" title="Редагувати модель">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Пагінація --}}
            <div class="card-footer bg-white border-top py-3 px-4 d-flex justify-content-center pagination-wrapper">
                {{ $models->links() }}
            </div>
        </div>
    </div>
@endsection
