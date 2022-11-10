 <div class="card-group justify-content-center">

     <table class="table table-striped table-hover">
         <tr>
             <th></th>
             <th>Department Name</th>
             <th>Created by</th>
             <th>Date</th>
             <th>

             </th>
         </tr>
         <?php if (isset($rows) && $rows) : ?>

         <?php foreach ($rows as $row) : ?>

         <tr>
             <td>
                 <a href="<?= ROOT ?>/single_department/<?= $row->department_id ?>?tab=employees">
                     <button class="btn btn-sm btn-primary"><i class="fa fa-chevron-right"></i></button>
                 </a>
             </td>
             <td><?= $row->department ?></td>
             <td><?= $row->user->firstname ?> <?= $row->user->lastname ?></td>
             <td><?= get_date($row->date) ?></td>

             <td>
                 <?php if (Auth::access('super_admin')) : ?>
                 <a href="<?= ROOT ?>/departments/edit/<?= $row->id ?>">
                     <button class="btn-sm btn btn-info text-white"><i class="fa fa-edit"></i></button>
                 </a>

                 <a href="<?= ROOT ?>/departments/delete/<?= $row->id ?>">
                     <button class="btn-sm btn btn-danger"><i class="fa fa-trash-alt"></i></button>
                 </a>
                 <?php endif; ?>
             </td>

         </tr>

         <?php endforeach; ?>
         <?php else : ?>
         <tr>
             <td colspan="5">
                 <center>No departments were found at this time</center>
             </td>
         </tr>
         <?php endif; ?>

     </table>
 </div>