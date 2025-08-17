<?php 

    class Employee{
        public static function all(){
            global $pdo;
            $sql = "SELECT * FROM employees";
            $statmnt = $pdo->query($sql);
            return $statmnt->fetchAll(PDO::FETCH_ASSOC);
        } //untuk mengambil semua data

        public static function find($id){
            global $pdo;
            $sql = "SELECT * FROM employees WHERE id =:id";
            $statmnt = $pdo->prepare($sql);
            $statmnt->execute(['id' => $id]);
            return $statmnt->fetch(PDO::FETCH_ASSOC);
        }

        public static function create($name, $address, $salary){
            global $pdo;
            $sql = "INSERT INTO employees (name, address, salary) values (:name, :address, :salary)";
            $statmnt = $pdo->prepare($sql);
            $statmnt->execute(['name' => $name,'address' => $address, 'salary' => $salary]);
        }

        public static function update($id, $name, $address, $salary){
            global $pdo;
            $sql = "UPDATE employees 
            SET name= :name, address = :address, salary = :salary  WHERE id = :id";
            $statmnt = $pdo->prepare($sql);
            $statmnt->execute(['name' => $name,'address' => $address, 'salary' => $salary, 'id' => $id]);
        }

        public static function delete($id){
            global $pdo;
            $sql = "DELETE FROM employees where id = :id";
            $statmnt = $pdo->prepare($sql);
            $statmnt->execute(['id' => $id]);
        }
    }





?>