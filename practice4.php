<!DOCTYPE html>

<html>

<head>

    <title>Student Table</title>

</head>

<body>

<h2>Student Management System</h2>

Name: <input id="name"><br><br>

Roll: <input id="roll"><br><br>

Department: <input id="dept"><br><br>

<button onclick="addStudent()">Add Student</button>

<br><br>

<table border="1" width="60%">

    <thead>

        <tr>

            <th>Name</th>

            <th>Roll</th>

            <th>Department</th>

            <th>Action</th>

        </tr>

    </thead>

    <tbody id="tableBody">

    </tbody>

</table>

<script>

function addStudent() {

    let name = document.getElementById("name").value.trim();

    let roll = document.getElementById("roll").value.trim();

    let dept = document.getElementById("dept").value.trim();

    if(name === "" || roll === "" || dept === "") {

        alert("All fields are required!");

        return;

    }

    let tableBody = document.getElementById("tableBody");

    // create row

    let row = document.createElement("tr");

    row.innerHTML = `

        <td>${name}</td>

        <td>${roll}</td>

        <td>${dept}</td>

        <td><button onclick="deleteRow(this)">Delete</button></td>

    `;

    tableBody.appendChild(row);

    document.getElementById("name").value = "";

    document.getElementById("roll").value = "";

    document.getElementById("dept").value = "";

}

function deleteRow(button) {

    button.parentElement.parentElement.remove();

}

</script>

</body>

</html>