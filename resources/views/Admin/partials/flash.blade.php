@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->has('delete'))
    <div class="alert alert-danger">{{ $errors->first('delete') }}</div>
@elseif ($errors->any())
    <div class="alert alert-danger">Please fix the highlighted fields.</div>
@endif