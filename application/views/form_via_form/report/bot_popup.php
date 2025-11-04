<!-- #@mitesh@15102025#BotRetrigger -->
<form action="<?=site_url('admin/formviaform/report/bot-retrigger')?>" method="post">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                <input type="hidden" name="audit_id" value="<?=$audit_id?>">
                <input type="hidden" name="form_id" value="<?=$form_id?>">
                <label class="form-label">Select Bot to Retrigger</label>
                <select name="bot_id" class="form-control">
                    <?php
                    foreach($botData as $record)
                    {
                        ?>
                        <option value="<?=$record->id?>"><?=$record->bot_name?></option>
                        <?php
                    }
                    ?>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <button type="submit" class="btn btn-success">Re-Trigger</button>
        </div>
    </div>
</form>