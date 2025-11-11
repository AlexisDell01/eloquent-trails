@if ($message = Session::get('success'))
    <div style="padding: 15px; background-color: #d4edda; border-radius: 5px;" class="alert alert-success">
        <p>{{ $message }}</p></div>
@endif

@if ($message = Session::get('danger'))
    <div style="padding: 15px; background-color: #f8d7da; border-radius: 5px;" class="alert alert-danger">
        <p>{{ $message }}</p></div>
@endif


