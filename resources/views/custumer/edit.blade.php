<style>
    /* Form Container */
form {
  background: #fff;
  padding: 20px;
  margin-top: 1rem;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  max-width: 500px;
}

/* Form title */
h3 {
  margin-bottom: 1rem;
  color: #2d3436;
  font-size: 1.4rem;
  border-left: 5px solid #0984e3;
  padding-left: 10px;
}
span {
    display: block;
    font-weight: 500;
    margin-bottom: 6px;
    color: red;
}
/* Labels */
label {
  display: block;
  font-weight: 500;
  margin-bottom: 6px;
  color: #333;
}

/* Inputs */
input[type="text"],
textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 6px;
  margin-bottom: 15px;
  font-size: 0.95rem;
  transition: border-color 0.3s, box-shadow 0.3s;
}

input[type="text"]:focus,
textarea:focus {
  border-color: #0984e3;
  box-shadow: 0 0 4px rgba(9, 132, 227, 0.3);
  outline: none;
}

/* Textarea */
textarea {
  min-height: 100px;
  resize: vertical;
}

/* Submit button */
form button[type="submit"] {
  background: #0984e3;
  color: #fff;
  border: none;
  padding: 10px 18px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.95rem;
  transition: background 0.3s;
}

form button[type="submit"]:hover {
  background: #74b9ff;
}

</style>
<h3>Edit Customer</h3>
<form action="{{ route('custumer.update', $dataeditcustumer->custumer_id)}}" method="POST">
    {{ csrf_field() }}
    @method('PUT')
    <label>Nama: </label>
    <input type="text" name="name" value="{{$dataeditcustumer->name}}" required>
    <br>
    @if ($errors->has('name'))
    <span>{{$errors->first('name')}}</span>
    @endif
    <br>
    <label>No Telepon: </label>
    <input type="text" name="phone" value="{{$dataeditcustumer->phone}}" required>
    <br>
    @if ($errors->has('phone'))
    <span>{{$errors->first('phone')}}</span>
    @endif
    <br>
    <label>Alamat: </label>
    <textarea name="address" >{{$dataeditcustumer->address}}</textarea>
    <br>
    @if ($errors->has('address'))
    <span>{{$errors->first('address')}}</span>
    @endif
    <br>
    <button type="submit">Edit</button>
</form>
