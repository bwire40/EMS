<h3>Tasks</h3>
<nav class="navbar navbar-light bg-light">
  <form class="form-inline">
    <div class="input-group">
      <div class="input-group-prepend">
        <span class="input-group-text" id="basic-addon1"><i class="fa fa-search"></i>&nbsp</span>
      </div>
      <input value="<?=!empty($_GET['find'])?$_GET['find']:''?>" name="find" type="text" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="basic-addon1">
      <input type="hidden" name="tab" value="tasks">
    </div>
  </form>
</nav>

<?php if($row->rank == 'employees'):?>
  <?php include(views_path('marked'))?>
<?php else:?>
  <?php include(views_path('tasks'))?>
<?php endif;?>
