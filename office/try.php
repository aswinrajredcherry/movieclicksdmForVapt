<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fixed First Three Columns Table</title>
<link rel="stylesheet" href="styles.css">
<style>
    .table-container {
  width: 100%;
  overflow-x: auto;
}

table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 8px;
  text-align: left;
  border-bottom: 1px solid #ccc;
  white-space: nowrap;
}

.sticky-col {
  position: sticky;
  left: 0;
  background: #fff;
  z-index: 1;
  border-right: 1px solid #ccc; /* Optional: for better visual separation */
}

.sticky-col + .sticky-col {
  left: 75px; /* Width of the first sticky column */
}

.sticky-col + .sticky-col + .sticky-col {
  left: 150px; /* Width of the first two sticky columns */
}

</style>
</head>
<body>

<div class="table-container">
  <table>
    <thead>
      <tr>
        <th class="sticky-col">Header 1</th>
        <th class="sticky-col">Header 2</th>
        <th class="sticky-col">Header 3</th>
        <th>Header 4</th>
        <th>Header 5</th>
        <th>Header 6</th>
        <th>Header 7</th>
        <th>Header 8</th>
        <th>Header 9</th>
        <th>Header 10</th>
        <th>Header 11</th>
        <th>Header 12</th>
        <th>Header 13</th>
        <th>Header 14</th>
        <th>Header 15</th>
        <th>Header 16</th>
        <th>Header 17</th>
        <th>Header 18</th>
        <th>Header 19</th>
        <th>Header 20</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="sticky-col">Row 1, Cell 1</td>
        <td class="sticky-col">Row 1, Cell 2</td>
        <td class="sticky-col">Row 1, Cell 3</td>
        <td>Row 1, Cell 4</td>
        <td>Row 1, Cell 5</td>
        <td>Row 1, Cell 6</td>
        <td>Row 1, Cell 7</td>
        <td>Row 1, Cell 8</td>
        <td>Row 1, Cell 9</td>
        <td>Row 1, Cell 10</td>
        <td>Row 1, Cell 11</td>
        <td>Row 1, Cell 12</td>
        <td>Row 1, Cell 13</td>
        <td>Row 1, Cell 14</td>
        <td>Row 1, Cell 15</td>
        <td>Row 1, Cell 16</td>
        <td>Row 1, Cell 17</td>
        <td>Row 1, Cell 18</td>
        <td>Row 1, Cell 19</td>
        <td>Row 1, Cell 20</td>
      </tr>
      <tr>
        <td class="sticky-col">Row 2, Cell 1</td>
        <td class="sticky-col">Row 2, Cell 2</td>
        <td class="sticky-col">Row 2, Cell 3</td>
        <td>Row 2, Cell 4</td>
        <td>Row 2, Cell 5</td>
        <td>Row 2, Cell 6</td>
        <td>Row 2, Cell 7</td>
        <td>Row 2, Cell 8</td>
        <td>Row 2, Cell 9</td>
        <td>Row 2, Cell 10</td>
        <td>Row 2, Cell 11</td>
        <td>Row 2, Cell 12</td>
        <td>Row 2, Cell 13</td>
        <td>Row 2, Cell 14</td>
        <td>Row 2, Cell 15</td>
        <td>Row 2, Cell 16</td>
        <td>Row 2, Cell 17</td>
        <td>Row 2, Cell 18</td>
        <td>Row 2, Cell 19</td>
        <td>Row 2, Cell 20</td>
      </tr>
      <!-- More rows as needed -->
    </tbody>
  </table>
</div>

</body>
</html>
