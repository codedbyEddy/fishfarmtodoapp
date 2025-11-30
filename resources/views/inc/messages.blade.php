 @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <l1>{{ $error }}</li>
            @endforeach    
        </ul>
    @endif

    @if (session('success'))
        {{ session('success') }}
    @endif