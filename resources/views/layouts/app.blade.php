<!DOCTYPE html>
<html>
<head>
    <title>Smart Decision Assistant</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 10px;
            text-align: center;
            margin-top: 20px;
        }

        main {
            padding: 20px;
        }

        h1 {
            margin: 0;
        }

        h2 {
            color: #2c3e50;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: white;
            margin-bottom: 10px;
            padding: 12px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        a {
            text-decoration: none;
            color: #2980b9;
            font-weight: bold;
        }

        a:hover {
            color: #1abc9c;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 12px;
            background: #3498db;
            color: white;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #2980b9;
        }
    </style>
</head>

<body>

<header>
    <h1>Smart Decision Assistant System</h1>
    <p>Choose smarter decisions based on priority and score</p>
</header>

<main class="container">
    @yield('content')
</main>

<footer>
    <p>© 2026 Smart Decision Assistant</p>
</footer>

</body>
</html>