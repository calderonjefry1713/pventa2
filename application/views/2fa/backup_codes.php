<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Códigos de Backup - PVENTA2</title>
    <link rel="stylesheet" href="<?php echo base_url('css/bootstrap.min.css'); ?>">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .backup-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .backup-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
        }

        .backup-header h2 {
            color: #333;
            margin-bottom: 5px;
            font-size: 28px;
        }

        .backup-header p {
            color: #666;
            margin: 0;
            font-size: 14px;
        }

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #856404;
            font-size: 14px;
            line-height: 1.6;
        }

        .codes-section {
            margin-bottom: 25px;
        }

        .codes-section h3 {
            color: #667eea;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .codes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .code-item {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 16px;
            text-align: center;
            user-select: all;
            position: relative;
            transition: all 0.3s;
        }

        .code-item:hover {
            background: #e3f2fd;
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
        }

        .code-item.used {
            opacity: 0.5;
            background: #f0f0f0;
            color: #999;
            text-decoration: line-through;
        }

        .code-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: #28a745;
            color: white;
            padding: 2px 6px;
            font-size: 10px;
            border-radius: 0 6px 0 6px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .code-item.used .code-badge {
            background: #dc3545;
            opacity: 1;
        }

        .code-item .code-badge.used-badge {
            opacity: 1;
        }

        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-card h4 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .stat-card p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }

        .btn {
            padding: 12px 15px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-download {
            background: #28a745;
            color: white;
        }

        .btn-download:hover {
            background: #218838;
        }

        .btn-print {
            background: #007bff;
            color: white;
        }

        .btn-print:hover {
            background: #0056b3;
        }

        .btn-regenerate {
            background: #ffc107;
            color: #333;
            grid-column: 1 / -1;
        }

        .btn-regenerate:hover {
            background: #e0a800;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            grid-column: 1 / -1;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 12px 15px;
            border-radius: 4px;
            font-size: 13px;
            color: #1565c0;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .backup-container {
                box-shadow: none;
                padding: 0;
            }

            .button-group, .info-box, .stats {
                display: none;
            }

            .codes-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }

            .code-item {
                page-break-inside: avoid;
            }
        }

        @media (max-width: 576px) {
            .backup-container {
                padding: 20px;
            }

            .backup-header h2 {
                font-size: 22px;
            }

            .codes-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                grid-template-columns: 1fr;
            }

            .btn-regenerate, .btn-back {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>
    <div class="backup-container">
        <div class="backup-header">
            <h2>🔐 Códigos de Backup</h2>
            <p>Códigos de contingencia para Google Authenticator</p>
        </div>

        <?php
        $totalCodigos = count($backup_codes);
        $usedCodigos = 0;
        $availableCodigos = 0;
        
        foreach ($backup_codes as $code) {
            if ($code->usado) {
                $usedCodigos++;
            } else {
                $availableCodigos++;
            }
        }
        ?>

        <div class="warning-box">
            ⚠️ <strong>Importante:</strong> Estos códigos son tus últimos recursos de acceso si pierdes tu autenticador.
            Guárdalos en un lugar <strong>seguro y privado</strong> (no los compartas con nadie).
        </div>

        <div class="stats">
            <div class="stat-card">
                <h4><?php echo $availableCodigos; ?></h4>
                <p>Disponibles</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <h4><?php echo $usedCodigos; ?></h4>
                <p>Usados</p>
            </div>
        </div>

        <div class="info-box">
            ℹ️ Cada código puede usarse <strong>una sola vez</strong> como alternativa a tu código de 6 dígitos.
        </div>

        <div class="codes-section">
            <h3>📋 Tus Códigos:</h3>
            <div class="codes-grid">
                <?php foreach ($backup_codes as $code): ?>
                    <div class="code-item <?php echo $code->usado ? 'used' : ''; ?>">
                        <span class="code-badge <?php echo $code->usado ? 'used-badge' : ''; ?>">
                            <?php echo $code->usado ? 'USADO' : 'ACTIVO'; ?>
                        </span>
                        <?php echo htmlspecialchars($code->codigo); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="button-group">
            <button class="btn btn-download" onclick="downloadCodes();">
                📥 Descargar
            </button>
            <button class="btn btn-print" onclick="print();">
                🖨️ Imprimir
            </button>
            <button class="btn btn-back" onclick="window.history.back();">
                ← Volver
            </button>
        </div>
    </div>

    <script>
        function downloadCodes() {
            const codes = Array.from(document.querySelectorAll('.code-item:not(.used)'))
                .map(el => el.textContent.trim())
                .join('\n');

            if (codes.length === 0) {
                alert('No hay códigos disponibles para descargar');
                return;
            }

            const element = document.createElement('a');
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(codes));
            element.setAttribute('download', 'pventa2_backup_codes_' + new Date().toISOString().split('T')[0] + '.txt');
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }
    </script>
</body>
</html>
