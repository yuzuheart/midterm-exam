<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
        padding: 10px;
    }
</style>

<h1>Laravel Features</h1>

<table style="border:1px solid black;">
    <thead>
        <div>
            <tr>
                <th>ID</th>
                <th>Feature Name</th>
                <th style="width:300;">Description</th>
            </tr>
        </div>
    </thead>
    <tbody>
        @foreach ($laraT as $laraT)
        <tr>
            <td> {{ $laraT->id }} </td>
            <td> {{ $laraT->name }} </td>
            <td> {{ $laraT->description }} </td>
        </tr>
        @endforeach
    </tbody>
</table>