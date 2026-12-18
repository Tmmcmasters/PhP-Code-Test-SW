<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Customer Comments</title>
</head>
<body>
    <h1>Customer Comments ({{ $comments->count() }})</h1>

    <table>
        <tr>
            <th>Order</th>
            <th>Comment</th>
            <th>Expected Ship Date</th>
        </tr>
        @foreach ($comments as $comment)
            <tr>
                <td>{{ $comment->orderid }}</td>
                <td>{{ $comment->comments }}</td>
                <td>{{ $comment->shipdate_expected }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
