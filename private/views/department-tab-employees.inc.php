	<nav class="navbar navbar-light bg-light">
	  <form class="form-inline">
	    <div class="input-group">
	      <div class="input-group-prepend">
	        <span class="input-group-text" id="basic-addon1"><i class="fa fa-search"></i>&nbsp</span>
	      </div>
	      <input type="text" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="basic-addon1">
	    </div>
	  </form>

	  	<div>
	  		<?php if(Auth::access('supervisor')):?>
	 
			<a href="<?=ROOT?>/single_department/employeeadd/<?=$row->department_id?>?select=true">
				<button class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>Add New</button>
			</a>			
			<a href="<?=ROOT?>/single_department/employeeremove/<?=$row->department_id?>?select=true">
				<button class="btn btn-sm btn-primary"><i class="fa fa-minus"></i>Remove</button>
			</a>
 			<?php endif;?>
 			
		</div>
			
	</nav>

<div class="card-group justify-content-center">
	<?php if(is_array($employees)):?>
		<?php foreach($employees as $employee):?>
			
			<?php 
				$row = $employee->user;
				include(views_path('user'));

			?>
		<?php endforeach;?>

	<?php else:?>
		<center><h4>No employees were found in this department</h4></center>
	<?php endif;?>

 </div>

<?php $pager->display()?>
