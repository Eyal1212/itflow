<?php

require_once '../../../includes/modal_header.php';

$entity_id = intval($_GET['id'] ?? 0);

$sql = mysqli_query($mysqli, "SELECT * FROM entities WHERE entity_id = $entity_id");
$row = mysqli_fetch_assoc($sql);

if (!$row) {
    echo "Entity not found.";
    exit;
}

$entity_name = nullable_htmlentities($row['entity_name']);
$entity_description = nullable_htmlentities($row['entity_description']);

?>

<div class="modal-header bg-dark">
    <h5 class="modal-title"><i class="fas fa-fw fa-edit mr-2"></i>Edit Entity</h5>
    <button type="button" class="close text-white" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>
<form action="post.php" method="post" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="hidden" name="entity_id" value="<?= $entity_id ?>">

    <div class="modal-body">

        <div class="form-group">
            <label>Name <strong class="text-danger">*</strong></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-fw fa-tag"></i></span>
                </div>
                <input type="text" class="form-control" name="name" value="<?= $entity_name ?>" placeholder="Entity Name" maxlength="200" required autofocus>
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-fw fa-info-circle"></i></span>
                </div>
                <textarea class="form-control" name="description" placeholder="Entity Description" rows="4"><?= $entity_description ?></textarea>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="submit" name="edit_entity" class="btn btn-primary text-bold"><i class="fas fa-check mr-2"></i>Save</button>
        <button type="button" class="btn btn-light" data-dismiss="modal"><i class="fa fa-times mr-2"></i>Cancel</button>
    </div>
</form>

<?php

require_once '../../../includes/modal_footer.php';
