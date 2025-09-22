<style>
    /* Base style */
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background: #f4f6f9;
  color: #333;
  padding: 20px;
}

/* Title */
h3 {
  margin-bottom: 1rem;
  color: #2d3436;
  font-size: 1.5rem;
  border-left: 5px solid #0984e3;
  padding-left: 10px;
}

/* Table container */
table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Header */
thead {
  background: #0984e3;
  color: #fff;
}

thead th {
  padding: 12px;
  text-align: left;
  font-weight: 600;
  font-size: 0.95rem;
}

/* Body rows */
tbody td {
  padding: 12px;
  border-bottom: 1px solid #eee;
}

tbody tr:hover {
  background: #f9fbfd;
}

/* Links */
a {
  color: #ffffff;
  text-decoration: none;
  font-weight: 500;
}

a:hover {
  text-decoration: underline;
}

/* Buttons */
button {
  background: #d63031;
  color: #fff;
  border: none;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: background 0.3s;
}

button:hover {
  background: #ff7675;
}

/* Action links in td */
td a {
  margin-right: 8px;
  color: #0984e3;
}

td a:hover {
  color: #74b9ff;
}

</style>
<h3>Customers</h3>
<table border="1">
    <thead>
        <tr>
            <th>no</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>
                <a href="{{ route('custumer.create')}}">+Create Category</a>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($custumer as $v )
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$v->name}}</td>
            <td>{{$v->phone}}</td>
            <td>{{$v->address}}</td>
            <td>
                <form action="{{ route('custumer.destroy', $v->custumer_id)}}"
                     method="POST" style="display: inline">
                {{ csrf_field() }}
                @method('DELETE')
                <a href="{{ route('custumer.edit', $v->custumer_id)}}">Edit</a>
                <button type="submit" onclick="return confirm('are you sure to delete?')">
                    Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
