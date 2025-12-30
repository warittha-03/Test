<?php
    if(!isset($_POST['send'])){
        ?>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            แบบฟอร์มลบข้อมูล<p>
            กรูณากรอกข้อมูลพนักงานที่ต้องการลบเลยนะคะ<p>
            รหัสพนักงาน : <input type="text" name="id_val"><p>
            <input type="submit" name="send" value="Submit">
            <input type="reset" name="cancel" value="Reset">
        </form>
        <?php
    }else{
        $id_val = $_POST['id_val'];
        
        $link = mysqli_connect("localhost","root","1234");
        mysqli_set_charset($link,'utf8');
        $sql = "use test";
        $result = mysqli_query($link,$sql);
        $sql = "Delete from testtable where id= '$id_val'";
        $result = mysqli_query($link,$sql);
        if($result){
            echo "ลบข้อมูลจากฐานข้อมูลสำเร็จ<br>";
            mysqli_close($link);
        }else{
            echo "ไม่สามารถลบข้อมูลจากฐานข้อมูลได้<br>";
        }
        echo "<a href=delete.php>กลับหน้าลบข้อมูล</a><br>";
        echo "<a href=home.html>กลับหน้าหลัก</a><br>";
    }
?>