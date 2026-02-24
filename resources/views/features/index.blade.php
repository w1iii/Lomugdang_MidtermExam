<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
        body {
            font-family: sans-serif;
            margin: 20px;
        }
        .welcome-message {
            color: blue;
        }

        table {
          border-collapse: collapse;
          width: 600px;
        }

        th, td {
          border: 1px solid #000;
          padding: 12px 16px;
          text-align: left;
          font-size: 14px;
        }

        th {
          font-weight: bold;
          text-align: center;
        }

        td:first-child {
          text-align: center;
          width: 50px;
        }

        td:nth-child(2) {
          width: 140px;
        }

        td:nth-child(3) {
          width: 380px;
        }

        .footer{
            margin-top:2rem;
            font-size:14px;
        }
        </style><title>Laravel Features</title>

</head>
<body>
    <a href="" target="_blank">Features </a>
    <div class="container">
        <h1>Laravel Features</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Feature Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($features as $feature)
                    <tr>
                        <td>{{ $feature->id }}</td>
                        <td>{{ $feature->name }}</td>
                        <td>{{ $feature->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">No features found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <footer class="footer">©2025 Web Development Technologies - Midterm Exam</footer>
</body>
</html>
