@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
                <div class="comment-form-wrap pt-5">
                    <h3 class="mb-5">Register</h3>
                    <form class="p-5 bg-light" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="form-group">
                                <label for="email">Username *</label>
                                <input type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" {{ old('name') }} id="email" name="name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror                        
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" {{ old('email') }} id="email" name="email">
                            @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="website">Password *</label>
                            <input type="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" id="website" name="password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="website">Password Confirmation *</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
                        </div>

                        <div class="form-group">
                            <button type="submit"  class="btn btn-primary" name="submit">Register</button>
                        </div>

                    </form>
                </div>
        </div>
    </div>
</div>
@endsection
