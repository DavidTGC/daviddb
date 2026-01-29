<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - DB David</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
        }
        
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f3ff 0%, #f0ebff 100%);
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
        }
        
        .login-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 10px 40px rgba(167, 139, 250, 0.2);
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(135deg, #2d1b4e 0%, #1e1b4b 100%);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            border-bottom: 4px solid #d8b4ff;
        }
        
        .login-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            font-family: 'Space Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .login-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .login-body {
            padding: 2.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #2d1b69;
            margin-bottom: 0.75rem;
            font-family: 'Inter', sans-serif;
        }
        
        .form-control {
            border: 2px solid #d8b4ff;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: rgba(240, 235, 255, 0.5);
        }
        
        .form-control:focus {
            border-color: #a78bfa;
            background-color: white;
            box-shadow: 0 0 0 0.2rem rgba(167, 139, 250, 0.25);
        }
        
        .btn-login {
            width: 100%;
            padding: 0.875rem;
            font-weight: 600;
            border-radius: 0.75rem;
            border: none;
            background: linear-gradient(135deg, #a78bfa, #c084fc);
            color: white;
            transition: all 0.3s ease;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, #c084fc, #a78bfa);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(167, 139, 250, 0.3);
            color: white;
        }
        
        .form-check {
            margin-bottom: 1.5rem;
        }
        
        .form-check-input {
            border: 2px solid #d8b4ff;
            width: 1.25em;
            height: 1.25em;
            margin-top: 0.3em;
        }
        
        .form-check-input:checked {
            background-color: #a78bfa;
            border-color: #a78bfa;
        }
        
        .form-check-label {
            color: #5a5c69;
            font-size: 0.95rem;
        }
        
        .alert {
            border-radius: 0.75rem;
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger {
            background-color: rgba(220, 38, 38, 0.1);
            color: #991b1b;
        }
        
        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-icon {
            font-size: 4rem;
            color: #a78bfa;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 576px) {
            .login-container {
                margin: 1rem;
            }
            
            .login-header {
                padding: 2rem 1.5rem;
            }
            
            .login-header h1 {
                font-size: 1.75rem;
            }
            
            .login-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <div class="login-header">
                <div class="logo-section">
                    <div class="logo-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
                <h1>DB David</h1>
                <p>Gestor de Relaciones Comerciales</p>
            </div>
            
            <div class="login-body">
                <h4 class="mb-4 fw-bold text-dark">Inicia sesión</h4>
                
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            Recuérdame
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                    </button>
                </form>
                
                <hr class="my-4">
                
                <p class="text-center text-muted small mb-0">
                    Demo: <strong>admin@example.com</strong> / <strong>password</strong>
                </p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
