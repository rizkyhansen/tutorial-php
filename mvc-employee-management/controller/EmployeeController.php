<?php 
    // penghubung antara view dan database
    require_once 'models/Employee.php';
    // menampilkan daftar karyawan
    class EmployeeController{
        public function index(){
            $employees = Employee::all();
            include 'views/employees/index.php';
        }

        //menampilkan form tambah karyawan
        public function create(){
            include 'views/employees/create.php';
        }

        //menyimpan data karyawan
        public function save(){
            $name = $_POST['name'];
            $address = $_POST['address'];
            $salary = $_POST['salary'];
            Employee::create($name,$address,$salary);
            header('location: index.php');
        }

        // menampilkan form edit
        public function edit($id){
            $employee = Employee::find($id);
            include 'views/employees/update.php';
        }

        // mengupdate data karyawan
        public function update($id){
            $name = $_POST['name'];
            $address = $_POST['address'];
            $salary = $_POST['salary'];
            Employee::update($id,$name,$address,$salary);
            header('location: index.php');
        }
        //menghapus karyawan
        public function delete($id){
            Employee::delete($id);
            header('location: index.php');
        }
    }
    


?>