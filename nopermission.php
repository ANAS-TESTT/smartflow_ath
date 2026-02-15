<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accès interdit</title>
<link rel="shortcut icon" href="images/favicon.png" type="image/ico" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #F9FAFB;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        color: #374151;
        -webkit-font-smoothing: antialiased;
    }
    
    .error-container {
        text-align: center;
        max-width: 480px;
        padding: 3rem 2rem;
        animation: fadeUp 0.5s ease-out;
    }
    
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .error-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        background: #FEE2E2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .error-icon svg {
        width: 40px;
        height: 40px;
        color: #DC2626;
    }
    
    h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.75rem;
    }
    
    p {
        font-size: 0.95rem;
        color: #6B7280;
        line-height: 1.6;
        margin-bottom: 2rem;
    }
    
    .btn-home {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: #4F46E5;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    
    .btn-home:hover {
        background: #4338CA;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
    }
    
    .footer-text {
        margin-top: 3rem;
        font-size: 0.75rem;
        color: #9CA3AF;
    }
</style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
            </svg>
        </div>
        <h1>Accès Interdit</h1>
        <p>Vous ne pouvez pas accéder à ce module.<br>Veuillez contacter votre administrateur système.</p>
        <a href="index.php" class="btn-home">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Retour à l'accueil
        </a>
        <div class="footer-text">SmartFLOW &copy; <?=date('Y');?></div>
    </div>
</body>
</html>
