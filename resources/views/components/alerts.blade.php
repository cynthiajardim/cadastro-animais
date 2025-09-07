@if(session()->has('success'))
    <div class='success'>
        {{session('success')}}
    </div>
@endif

@if(session()->has('message'))
    <div class='message'>
        {{session('message')}}
    </div>
@endif