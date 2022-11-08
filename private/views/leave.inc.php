 <?php
    $image = get_image($row->image, $row->gender);
    ?>
 <div class="card m-2 shadow-sm mx-auto" style="max-width: 20rem;min-width: 20rem; background:#FDFAF6 ; border:none;">
     <img src="<?= $image ?>" class=" rounded-circle card-img-top w-75 d-block mx-auto mt-1" alt="Card image cap">
     <div class="card-body">
         <center>
             <h5 class="card-title"><?= $row->firstname ?> <?= $row->lastname ?></h5>
         </center>
         <center>
             <p class="card-text py-2"><?= str_replace("_", " ", $row->rank) ?></p>
         </center>
         <a href="<?= ROOT ?>/profile/<?= $row->leave_id ?>" class="btn btn-primary" style="width:100%;">Profile</a>

         <?php if (isset($_GET['select'])) : ?>
         <button name="selected" value="<?= $row->leave_id ?>" class="btn btn-danger mt-2"
             style="width:100%;">Select</button>
         <?php endif; ?>

     </div>
 </div>