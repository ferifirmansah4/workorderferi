@extends('layouts.master', ['noSidebar' => true, 'noHeader' => true])
@section('content')

<style>
body.login-page {
    background: #f2f2f2;
    padding: 0 !important;
    margin: 0 !important;
}

.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.form-control, .btn {
    width: 100%;
    padding: 14px;
    font-size: 16px;
}

@media (max-width: 768px) {
    .form-control, .btn {
        width: 100%;
        padding: 14px;
        font-size: 16px;
    }
}
</style>

<div class="login-container">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-sm-8 col-md-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="text-center mb-4">Login Work Order</h3>


                    <form method="POST" action="{{ route('actionLogin') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-gradient-primary">Login</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}'
});
</script>
@endif
@endsection