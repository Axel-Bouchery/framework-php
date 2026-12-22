<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Carnet de contacts') ?></title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            margin: 0;
            background-color: #ffffff;
            color: #1a1a1a;
            line-height: 1.5;
            font-size: 15px;
        }
        header {
            border-bottom: 1px solid #e0e0e0;
            background-color: #ffffff;
        }
        .header-inner {
            max-width: 800px;
            margin: 0 auto;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .brand {
            font-weight: 700;
            color: #1a1a1a;
            text-decoration: none;
            font-size: 1rem;
        }
        nav {
            display: flex;
            gap: 1.25rem;
            flex-wrap: wrap;
        }
        nav a {
            color: #555555;
            text-decoration: none;
            font-size: 0.92rem;
        }
        nav a:hover {
            color: #1a1a1a;
            text-decoration: underline;
        }
        main {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1.25rem 3rem;
        }
        h1 {
            margin: 0 0 0.5rem 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: #111111;
        }
        p {
            margin: 0 0 1rem 0;
            color: #333333;
        }
        a {
            color: #1a1a1a;
        }
        .count {
            font-size: 0.95rem;
            color: #444444;
            padding: 0.75rem 0;
            border-top: 1px solid #eaeaea;
            border-bottom: 1px solid #eaeaea;
            margin: 1.25rem 0;
        }
        .actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            margin-top: 1.25rem;
            flex-wrap: wrap;
        }
        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 1rem;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5rem;
        }
        th {
            text-align: left;
            font-weight: 600;
            font-size: 0.85rem;
            color: #555555;
            border-bottom: 2px solid #1a1a1a;
            padding: 0.5rem 0.6rem 0.5rem 0;
        }
        td {
            border-bottom: 1px solid #e5e5e5;
            padding: 0.6rem 0.6rem 0.6rem 0;
            font-size: 0.93rem;
        }
        form {
            max-width: 440px;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        input {
            width: 100%;
            padding: 0.5rem 0.6rem;
            border: 1px solid #bbbbbb;
            border-radius: 2px;
            font-size: 0.95rem;
            font-family: inherit;
        }
        input:focus {
            outline: 1px solid #1a1a1a;
            border-color: #1a1a1a;
        }
        .btn {
            display: inline-block;
            padding: 0.45rem 0.9rem;
            background-color: #1a1a1a;
            color: #ffffff;
            text-decoration: none;
            border: 1px solid #1a1a1a;
            border-radius: 2px;
            cursor: pointer;
            font-size: 0.9rem;
            font-family: inherit;
        }
        .btn:hover {
            background-color: #333333;
        }
        .btn-outline {
            background-color: #ffffff;
            color: #1a1a1a;
            border-color: #bbbbbb;
        }
        .btn-outline:hover {
            background-color: #f5f5f5;
        }
        .btn-danger {
            background-color: #a11a1a;
            border-color: #a11a1a;
        }
        .btn-danger:hover {
            background-color: #7d1414;
        }
        .error {
            color: #a11a1a;
            font-size: 0.85rem;
            margin-top: 0.2rem;
        }
        dl {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 0.5rem 1rem;
            margin: 1.25rem 0;
            padding: 1rem 0;
            border-top: 1px solid #eaeaea;
            border-bottom: 1px solid #eaeaea;
        }
        dt {
            color: #666666;
            font-size: 0.9rem;
        }
        dd {
            margin: 0;
            font-size: 0.95rem;
        }
        ul.plain {
            padding-left: 1.2rem;
            margin: 1rem 0 0 0;
        }
        ul.plain li {
            margin-bottom: 0.4rem;
        }
        code {
            font-family: Consolas, Menlo, monospace;
            font-size: 0.88em;
            background-color: #f3f3f3;
            padding: 0.1rem 0.3rem;
        }
        footer {
            max-width: 800px;
            margin: 0 auto;
            padding: 1rem 1.25rem 2rem;
            border-top: 1px solid #e5e5e5;
            color: #777777;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <nav>
                <a href="/">Accueil</a>
                <a href="/contacts">Contacts</a>
                <a href="/contacts/create">Ajouter</a>
            </nav>
        </div>
    </header>

    <main>
        <?= $content ?>
    </main>
</body>
</html>
