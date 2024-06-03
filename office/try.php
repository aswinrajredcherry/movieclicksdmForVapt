<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixed Column Table</title>
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <!-- DataTables FixedColumns CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/3.3.2/css/fixedColumns.dataTables.min.css">
    <style>
        /* Custom styles to ensure the table fits nicely */
        th, td {
            white-space: nowrap;
        }
        div.dataTables_wrapper {
            width: 100%;
            margin: 0 auto;
        }
        table.dataTable thead th,
        table.dataTable tbody td {
            border: 1px solid #ddd;
        }
        table.dataTable {
            width: 100%;
        }
    </style>
</head>
<body>
    <table id="example" class="display nowrap" style="width:100%">
        <thead>
            <tr>
                <th>Fixed Column</th>
                <th>Column 1</th>
                <th>Column 2</th>
                <th>Column 3</th>
                <th>Column 4</th>
                <th>Column 5</th>
                <th>Column 6</th>
                <th>Column 7</th>
                <th>Column 8</th>
                <th>Column 9</th>
                <th>Column 10</th>
                <th>Column 11</th>
                <th>Column 12</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Fixed Data 1</td>
                <td>Data 1-1</td>
                <td>Data 1-2</td>
                <td>Data 1-3</td>
                <td>Data 1-4</td>
                <td>Data 1-5</td>
                <td>Data 1-6</td>
                <td>Data 1-7</td>
                <td>Data 1-8</td>
                <td>Data 1-9</td>
                <td>Data 1-10</td>
                <td>Data 1-11</td>
                <td>Data 1-12</td>
            </tr>
            <tr>
                <td>Fixed Data 2</td>
                <td>Data 2-1</td>
                <td>Data 2-2</td>
                <td>Data 2-3</td>
                <td>Data 2-4</td>
                <td>Data 2-5</td>
                <td>Data 2-6</td>
                <td>Data 2-7</td>
                <td>Data 2-8</td>
                <td>Data 2-9</td>
                <td>Data 2-10</td>
                <td>Data 2-11</td>
                <td>Data 2-12</td>
            </tr>
            <!-- Add more rows as needed -->
        </tbody>
    </table>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- DataTables FixedColumns JS -->
    <script src="https://cdn.datatables.net/fixedcolumns/3.3.2/js/dataTables.fixedColumns.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                scrollY: '400px',
                scrollX: true,
                scrollCollapse: true,
                paging: false,
                fixedColumns: {
                    leftColumns: 1
                }
            });
        });
    </script>
</body>
</html>
