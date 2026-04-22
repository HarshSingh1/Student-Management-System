<!-- Check console if you found any problem here, when it comes to setting up AJAX -->
<!-- CRUD - Create, Read, Update and Delete -->
<?php
   session_start();
   include 'mysql_DB/db.php';

   if (!isset($_SESSION['user_id'])) {
      http_response_code(401);
      echo 'Unauthorized access.';
      exit();
   }

   $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

   // Keep schema up to date for existing databases.
   mysqli_query($conn, "ALTER TABLE `tblinformation` ADD COLUMN IF NOT EXISTS `class` VARCHAR(30) NOT NULL DEFAULT ''");
   mysqli_query($conn, "ALTER TABLE `tblinformation` ADD COLUMN IF NOT EXISTS `rollno` VARCHAR(20) NOT NULL DEFAULT ''");
   mysqli_query($conn, "ALTER TABLE `tblinformation` ADD COLUMN IF NOT EXISTS `phone` VARCHAR(20) NOT NULL DEFAULT ''");
   mysqli_query($conn, "ALTER TABLE `tblinformation` ADD COLUMN IF NOT EXISTS `course` VARCHAR(80) NOT NULL DEFAULT ''");

   mysqli_query(
      $conn,
      "CREATE TABLE IF NOT EXISTS `tblnotice` (
         `noticeid` INT NOT NULL AUTO_INCREMENT,
         `notice_text` TEXT NOT NULL,
         `created_by` VARCHAR(100) NOT NULL,
         `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`noticeid`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
   );

   // Start of Saving Records into the Database
   if(isset($_POST['savingrecord']))
   {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can add records.';
         exit();
      }
      
      $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
      $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
      $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
      $class = mysqli_real_escape_string($conn, $_POST['class']);
      $rollno = mysqli_real_escape_string($conn, $_POST['rollno']);
      $phone = mysqli_real_escape_string($conn, $_POST['phone']);
      $course = mysqli_real_escape_string($conn, $_POST['course']);

      $insert = "INSERT INTO `tblinformation` (firstname, middlename, lastname, class, rollno, phone, course) VALUES ('$firstname', '$middlename', '$lastname', '$class', '$rollno', '$phone', '$course')";
      $runinsert = mysqli_query($conn, $insert);
   }
   // End of Saving Records into the Database

   // Start of Getting Records into the Database
   if(isset($_POST['loadingrecord']))
   {
      $selectcount = "SELECT * FROM `tblinformation`";
      $runselectcount = mysqli_query($conn, $selectcount);
      
      // Output total records
      echo ' <p> Total Record/s:  '. mysqli_num_rows($runselectcount). '</p>';

      echo 
      '
      <table class="table table-bordered">
         <thead class="thead-dark">
            <tr>
               <th width="1%">#</th>
               <th>First Name</th>
               <th>Middle Name</th>
               <th>Last Name</th>
               <th>Class</th>
               <th>Roll No</th>
               <th>Phone</th>
               <th>Course</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
      '; ?>

         <?php
            $select = "SELECT * FROM `tblinformation` ORDER BY `firstname` ASC";
            $runselect = mysqli_query($conn, $select);
            $count = 1;
            while($rowselect = mysqli_fetch_assoc($runselect))
            {
               $firstname = htmlspecialchars($rowselect['firstname']);
               $middlename = htmlspecialchars($rowselect['middlename']);
               $lastname = htmlspecialchars($rowselect['lastname']);
               $class = htmlspecialchars($rowselect['class']);
               $rollno = htmlspecialchars($rowselect['rollno']);
               $phone = htmlspecialchars($rowselect['phone']);
               $course = htmlspecialchars($rowselect['course']);
               $studentId = (int)$rowselect['studentid'];

               $jsFirstName = str_replace("'", "\\'", $rowselect['firstname']);
               $jsMiddleName = str_replace("'", "\\'", $rowselect['middlename']);
               $jsLastName = str_replace("'", "\\'", $rowselect['lastname']);
               $jsClass = str_replace("'", "\\'", $rowselect['class']);
               $jsRollNo = str_replace("'", "\\'", $rowselect['rollno']);
               $jsPhone = str_replace("'", "\\'", $rowselect['phone']);
               $jsCourse = str_replace("'", "\\'", $rowselect['course']);

               $actionButtons = '';
               if ($isAdmin) {
                  $actionButtons = '
                        <div class="btn-group" role="group">
                           <button onclick="remove(\''.$studentId.'\' )" type="button" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                           <button onclick="edit(\''.$studentId.'\', \''.$jsFirstName.'\', \''.$jsMiddleName.'\', \''.$jsLastName.'\', \''.$jsClass.'\', \''.$jsRollNo.'\', \''.$jsPhone.'\', \''.$jsCourse.'\')" type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editStudent"><i class="fas fa-edit"></i></button>
                        </div>
                  ';
               } else {
                  $actionButtons = '<span class="badge badge-secondary">View only</span>';
               }

               echo 
               '
                  <tr>
                     <td>'.$count++.'.</td>
                     <td>'.$firstname.'</td>
                     <td>'.$middlename.'</td>
                     <td>'.$lastname.'</td>
                     <td>'.$class.'</td>
                     <td>'.$rollno.'</td>
                     <td>'.$phone.'</td>
                     <td>'.$course.'</td>
                     <td width="3%">
                        '.$actionButtons.'
                     </td>
                  </tr>
               ';
            }
         ?>
   <?php
      echo 
      '
         </tbody>
      </table>
      ';
   }
   // End of Getting Records into the Database

   // Start Update Records into the Database
   if(isset($_POST['updatingrecord']))
   {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can update records.';
         exit();
      }

      $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
      $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
      $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
      $class = mysqli_real_escape_string($conn, $_POST['class']);
      $rollno = mysqli_real_escape_string($conn, $_POST['rollno']);
      $phone = mysqli_real_escape_string($conn, $_POST['phone']);
      $course = mysqli_real_escape_string($conn, $_POST['course']);

      $update = "UPDATE `tblinformation` SET firstname='$firstname', middlename='$middlename', lastname='$lastname', class='$class', rollno='$rollno', phone='$phone', course='$course' WHERE studentid = '$_POST[student_ID]'";
      $updateRecord = mysqli_query($conn, $update);
   }
   // End of Update Records into the Database 

   // Start of Deleting Records into the Database
   if(isset($_POST['deleterecord']))
   {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can delete records.';
         exit();
      }

      $student_ID = $_POST['studentid'];
      $delete = "DELETE FROM `tblinformation` WHERE studentid = '$student_ID'";
      $rundelete = mysqli_query($conn, $delete);
   }
   // End of Deleting Records into the Database

   if (isset($_POST['postnotice'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can post notices.';
         exit();
      }

      $noticeText = trim($_POST['notice_text'] ?? '');
      if ($noticeText !== '') {
         $noticeEsc = mysqli_real_escape_string($conn, $noticeText);
         $createdBy = mysqli_real_escape_string($conn, $_SESSION['name'] ?? 'Admin');
         mysqli_query($conn, "INSERT INTO `tblnotice` (notice_text, created_by) VALUES ('$noticeEsc', '$createdBy')");
      }
   }

   if (isset($_POST['deletenotice'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can delete notices.';
         exit();
      }

      $noticeId = (int)($_POST['noticeid'] ?? 0);
      if ($noticeId > 0) {
         mysqli_query($conn, "DELETE FROM `tblnotice` WHERE noticeid = '$noticeId'");
      }
   }

   if (isset($_POST['loadingnotice'])) {
      $noticeQuery = "SELECT * FROM `tblnotice` ORDER BY `noticeid` DESC";
      $runNoticeQuery = mysqli_query($conn, $noticeQuery);

      echo '<div class="card"><div class="card-body"><h5 class="card-title mb-3">Notice Board</h5>';

      if (mysqli_num_rows($runNoticeQuery) === 0) {
         echo '<p class="text-muted mb-0">No notices posted yet.</p>';
      } else {
         echo '<ul class="list-group">';
         while ($rowNotice = mysqli_fetch_assoc($runNoticeQuery)) {
            $noticeId = (int)$rowNotice['noticeid'];
            $safeText = nl2br(htmlspecialchars($rowNotice['notice_text']));
            $safeBy = htmlspecialchars($rowNotice['created_by']);
            $safeTime = htmlspecialchars($rowNotice['created_at']);
            $deleteButton = '';
            if ($isAdmin) {
               $deleteButton = '<button type="button" class="btn btn-sm btn-danger" onclick="deleteNotice('.$noticeId.')"><i class="fas fa-trash"></i></button>';
            }
            echo '<li class="list-group-item"><div class="d-flex justify-content-between align-items-start"><div><div>'.$safeText.'</div><small class="text-muted">By '.$safeBy.' on '.$safeTime.'</small></div>'.$deleteButton.'</div></li>';
         }
         echo '</ul>';
      }

      echo '</div></div>';
   }
?>