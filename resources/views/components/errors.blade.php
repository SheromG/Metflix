@if ($errors->any())
    <ul role="alert" {{ $attributes->class('rounded-field border border-error bg-error/20 p-4') }}>
        @foreach (array_unique($errors->all()) as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
