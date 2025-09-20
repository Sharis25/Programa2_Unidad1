@extends('app.inicio')
@section('title')
    Registro
@endsection
@section('contenedor')





<div class="container" style= "width: 400px;">
<form action="{{route('hacer-registro')}}" method="POST">
  @csrf

  <div class="text-center mb-4" style="border-bottom: 3px solid #778fa9; padding-bottom: 10px;">
        <h3 class="text-primary">Registro</h3>
  </div>
      <!-- Email input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form2Example1">Nombre</label>
    <input name ="nombre" type="text" id="form2Example1" class="form-control @error('nombre')@enderror" />
    @error('nombre')
      <p class="text-danger">
        {{$message}}
      </p>
    @enderror
  </div>

  <!-- Email input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form2Example1">Correo</label>
    <input name ="email" type="email" id="form2Example1" class="form-control @error('email')@enderror" />
    @error('email')
      <p class="text-danger">
        {{$message}}
      </p>
    @enderror
  </div>

  <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form2Example2">Contraseña</label>
    <input name ="password" type="password" id="form2Example2" class="form-control @error('password')@enderror" />
    @error('password')
      <p class="text-danger">
        {{$message}}
      </p>
    @enderror
  </div>

    <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form2Example2">Confirmar Contraseña</label>
    <input name ="password_confirmation" type="password" id="password_confirmation" class="form-control" />
  </div>

  <!-- 2 column grid layout for inline styling -->
  <div class="row mb-4">
    <div class="col d-flex justify-content-center">
      <!-- Checkbox -->
    </div>

  <!-- Submit button -->
  <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4">Registrar</button>

    <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
      <i class="fab fa-google"></i>
    </button>

    <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
      <i class="fab fa-twitter"></i>
    </button>

    <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
      <i class="fab fa-github"></i>
    </button>
  </div>
</form>
@endsection
</div>