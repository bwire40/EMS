<div class="table-responsive">

	<a href="<?=ROOT?>/single_task/<?=$row->task_id?>">
		<button class="btn btn-sm float-end btn-primary"><i class="fa fa-chevron-left"></i>Back</button>
	</a>
<table class="table table-striped table-hover caption-top">
	
	<caption>employee scores</caption>
	<tr><th>employee Name</th><th>Score</th></tr>
	
	<?php if($employee_scores):?>
		<?php foreach($employee_scores as $score):?>
			<tr><td><?=$score->user->firstname?> <?=$score->user->lastname?></td><td><?=$score->score?>%</td></tr>
		<?php endforeach;?>
	<?php endif;?>

</table>
</div>