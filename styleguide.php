<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFlow Style Guide & Design System</title>
    <link rel="stylesheet" href="styles/css/soft-elegance.css">
    <link rel="stylesheet" href="styles/css/general.css">
    <style>
        body {
            overflow: auto !important;
            padding: 2rem;
            background: var(--neutral-50);
        }
        .sg-section {
            margin-bottom: 4rem;
            background: var(--sf-white);
            padding: 2rem;
            border-radius: var(--sf-radius-lg);
            box-shadow: var(--sf-shadow-sm);
        }
        .sg-title {
            font-size: var(--sf-text-2xl);
            font-weight: var(--sf-weight-bold);
            margin-bottom: 1.5rem;
            color: var(--sf-gray-900);
            border-bottom: 2px solid var(--sf-gray-200);
            padding-bottom: 0.5rem;
        }
        .sg-subtitle {
            font-size: var(--sf-text-lg);
            font-weight: var(--sf-weight-semibold);
            margin: 1.5rem 0 1rem;
            color: var(--sf-gray-700);
        }
        .color-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
        .color-swatch {
            height: 100px;
            border-radius: var(--sf-radius-md);
            margin-bottom: 0.5rem;
            border: 1px solid var(--sf-gray-200);
        }
        .color-card {
            text-align: center;
        }
        .color-name {
            font-weight: var(--sf-weight-medium);
            font-size: var(--sf-text-sm);
        }
        .color-hex {
            font-size: var(--sf-text-xs);
            color: var(--sf-gray-500);
        }
        /* Mocking the structure for specific selectors */
        .mock-sidebar {
            width: 250px;
            background: var(--sf-white);
            border: 1px solid var(--sf-gray-200);
            padding: 1rem;
            border-radius: var(--sf-radius-md);
        }
    </style>
</head>
<body>

    <div class="sg-section">
        <h1 class="sg-title">Brand Colors & Palette</h1>
        <div class="sg-subtitle">Primary Brand (#A3754A)</div>
        <div class="color-grid">
            <div class="color-card">
                <div class="color-swatch" style="background: var(--primary-500);"></div>
                <div class="color-name">Primary 500</div>
                <div class="color-hex">#A3754A</div>
            </div>
            <div class="color-card">
                <div class="color-swatch" style="background: var(--primary-600);"></div>
                <div class="color-name">Primary 600 (Hover)</div>
                <div class="color-hex">#8B6340</div>
            </div>
            <div class="color-card">
                <div class="color-swatch" style="background: var(--primary-50);"></div>
                <div class="color-name">Primary 50</div>
                <div class="color-hex">#FCF9F6</div>
            </div>
        </div>
    </div>

    <div class="sg-section">
        <h1 class="sg-title">Interactive Elements (Hover States)</h1>
        
        <div class="sg-subtitle">Buttons</div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <button>Primary Button</button>
            <input type="button" value="Input Button" />
            <a href="#" class="button">Link as Button</a>
            <div class="button">Div Button</div>
        </div>
        <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">Hover to see the 100% opacity effect (Solid Brand Color). Click to see Active state (90% opacity).</p>

        <div class="sg-subtitle">Navigation Items (Sidebar Style)</div>
        <div class="mock-sidebar" id="lesmenus">
            <div class="titre">
                <img src="images/home.png" alt="icon">
                <span>Dashboard</span>
            </div>
            <div class="titre activec">
                <img src="images/settings.png" alt="icon">
                <span>Active Item</span>
            </div>
            <div class="titre">
                <img src="images/user.png" alt="icon">
                <span>Profile</span>
            </div>
        </div>
    </div>

    <div class="sg-section">
        <h1 class="sg-title">Data Tables</h1>
        <p>Secondary rows should have 5-10% opacity of brand color. Hover rows should be slightly darker (15%).</p>
        
        <table id="liste" style="width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="pair">
                    <td>001</td>
                    <td>Primary Row (White)</td>
                    <td>Active</td>
                    <td>2023-10-01</td>
                    <td><img src="images/edit.gif" alt="Edit"></td>
                </tr>
                <tr class="impair">
                    <td>002</td>
                    <td>Secondary Row (Accent 6%)</td>
                    <td>Pending</td>
                    <td>2023-10-02</td>
                    <td><img src="images/edit.gif" alt="Edit"></td>
                </tr>
                <tr class="pair">
                    <td>003</td>
                    <td>Primary Row (White)</td>
                    <td>Active</td>
                    <td>2023-10-03</td>
                    <td><img src="images/edit.gif" alt="Edit"></td>
                </tr>
                <tr class="impair">
                    <td>004</td>
                    <td>Secondary Row (Accent 6%)</td>
                    <td>Inactive</td>
                    <td>2023-10-04</td>
                    <td><img src="images/edit.gif" alt="Edit"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="sg-section">
        <h1 class="sg-title">Cards (Dashboard)</h1>
        <table id="listeDeMenu">
            <tr>
                <td class="element">
                    <img src="images/icon.png" alt="icon">
                    Dashboard Card 1
                </td>
                <td class="element">
                    <img src="images/icon.png" alt="icon">
                    Dashboard Card 2
                </td>
            </tr>
        </table>
    </div>

</body>
</html>