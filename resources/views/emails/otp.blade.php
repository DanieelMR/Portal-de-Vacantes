<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Código de Verificación</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f8f9fa;">
    <div style="background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #003366; padding-bottom: 20px;">
            <h1 style="color: #003366; margin: 0; font-size: 28px;">Portal de Vacantes</h1>
            <p style="color: #0055a4; margin: 5px 0 0 0; font-size: 16px;">Instituto Tecnológico de Cuautla</p>
        </div>
        
        <!-- Main Content -->
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #003366; margin-bottom: 20px;">Código de Verificación</h2>
            <p style="font-size: 16px; color: #333; margin-bottom: 25px;">
                Para completar tu acceso al portal, ingresa el siguiente código:
            </p>
            
            <!-- Code Display -->
            <div style="background-color: #f4f7f6; padding: 25px; border-radius: 8px; margin: 25px 0; border: 3px solid #0055a4;">
                <div style="background-color: white; padding: 20px; border-radius: 5px; display: inline-block;">
                    <span style="font-size: 36px; font-weight: bold; color: #003366; letter-spacing: 8px; font-family: 'Courier New', monospace;">{{ $code }}</span>
                </div>
            </div>
            
            <!-- Expiration Notice -->
            <div style="background-color: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107; margin: 20px 0;">
                <p style="margin: 0; color: #856404; font-size: 14px;">
                    <strong>⏰ Este código expira en 10 minutos</strong><br>
                    Úsalo pronto para acceder al portal
                </p>
            </div>
        </div>
        
        <!-- Instructions -->
        <div style="background-color: #e7f3ff; padding: 20px; border-radius: 5px; margin: 20px 0;">
            <h3 style="color: #0055a4; margin-top: 0;">¿Cómo usar este código?</h3>
            <ol style="color: #333; margin: 0; padding-left: 20px;">
                <li>Regresa a la página de login del portal</li>
                <li>Ingresa este código de 6 dígitos</li>
                <li>Haz clic en "Verificar"</li>
            </ol>
        </div>
        
        <!-- Security Notice -->
        <div style="background-color: #f8d7da; padding: 15px; border-radius: 5px; border-left: 4px solid #dc3545; margin: 20px 0;">
            <p style="margin: 0; color: #721c24; font-size: 14px;">
                <strong>🔒 Importante:</strong> Si no solicitaste este código, ignora este mensaje. 
                No compartas este código con nadie.
            </p>
        </div>
        
        <!-- Footer -->
        <div style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6;">
            <p style="color: #6c757d; font-size: 12px; margin: 0;">
                Este es un mensaje automático del Portal de Vacantes y Prácticas Profesionales<br>
                Instituto Tecnológico de Cuautla
            </p>
        </div>
    </div>
</body>
</html>
