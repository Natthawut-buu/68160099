<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title> Workshop #HTML - FORM</title>
        <link rel="stylesheet" href="css/mycss.css">
    </head>
        <body>
            <h1>Workshop #HTML - FORM</h1>
            <form action="#" method="get">
                <table>
                    <tr>
                        <td><label for="fname">ชื่อ</label></td>
                        <td><input type="text" id="fname" name="fname"></td>
                    </tr>

                    <tr>
                        <td><label for="lname">นามสกุล</label></td>
                        <td><input type="text" id="lname" name="lname"></td>
                    </tr>

                    <tr>
                        <td><label for="birthdate">วัน/เดือน/ปีเกิด</label></td>
                        <td><input type="date" id="birthdate" name="birthdate"></td>
                    </tr>

            <tr>

                    <td><label for="age">อายุ</label></td>
                <td><input type="number" id="age" name="age" min="0" max="120"></td> <!-- รับตัวเลข, min/max คือค่าต่ำสุดและสูงสุด -->
            </tr>

            <!-- แถวที่ 5: เพศ -->
            <tr>
                <td>เพศ</td>
                <td>
                    <!-- radio ที่ name เหมือนกัน จะเลือกได้อย่างเดียว, value คือค่าที่ถูกส่ง -->
                    <input type="radio" id="male" name="gender" value="male"><label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="female"><label for="female">หญิง</label>
                </td>
            </tr>

            <!-- แถวที่ 6: รูป -->
            <tr>
                <td><label for="photo">รูป</label></td>
                <td><input type="file" id="photo" name="photo" accept="image/*"></td> <!-- เลือกไฟล์, accept ให้เลือกรูปภาพ -->
            </tr>

            <!-- แถวที่ 7: ที่อยู่ -->
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="5" cols="20"></textarea></td> <!-- พิมพ์ได้หลายบรรทัด, rows = สูง, cols = กว้าง -->
            </tr>

            <!-- แถวที่ 8: สีที่ชอบ -->
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color"> <!-- รายการแบบเลื่อนลง -->
                        <option value="red">สีแดง</option> <!-- ตัวแรกคือค่าเริ่มต้น -->
                        <option value="green">สีเขียว</option>
                        <option value="blue">สีน้ำเงิน</option>
                    </select>
                </td>
            </tr>

            <!-- แถวที่ 9: แนวเพลง -->
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" id="life" name="music" value="life"><label for="life">เพื่อชีวิต</label>
                    <input type="radio" id="country" name="music" value="country"><label for="country">ลูกทุ่ง</label>
                    <input type="radio" id="other" name="music" value="other"><label for="other">อื่นๆ</label>
                </td>
            </tr>

            <!-- แถวที่ 10: ยินยอมให้เก็บข้อมูล -->
            <tr>
                <td colspan="2"> <!-- รวม 2 คอลัมน์เป็นช่องเดียว -->
                    <br> <!-- br = ขึ้นบรรทัดใหม่ ใช้เว้นระยะ -->
                    <input type="checkbox" id="consent" name="consent"><label for="consent">ยินยอมให้เก็บข้อมูล</label> <!-- ช่องติ๊กถูก -->
                    <br><br><br>
                </td>
            </tr>

            <!-- แถวที่ 11: ปุ่ม -->
            <tr>
                <td><input type="reset" value="Reset"></td> <!-- ล้างข้อมูลกลับเป็นค่าเริ่มต้น -->
                <td style="text-align: center;"><input type="submit" value="Submit"></td> <!-- ส่งข้อมูล และจัดปุ่มไว้กลางช่อง -->
            </tr>

        </table> <!-- จบตาราง -->
    </form> <!-- จบฟอร์ม -->

</body>
</html>
