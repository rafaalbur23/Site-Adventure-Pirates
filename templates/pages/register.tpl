{include file='file:core/header.tpl'}

<style>
/* ===== Premium Registration Page (compatible with your site) ===== */

.reg-panel {
    border-radius: 14px !important;
    background: linear-gradient(180deg,#ffffff,#f6f9ff);
    box-shadow: 0 8px 22px rgba(0,0,0,0.15);
    border: none !important;
}

.reg-panel .panel-heading {
    border-radius: 14px 14px 0 0 !important;
    background: #0077cc !important;
    color: #fff !important;
    font-weight: 700;
    padding: 14px 18px !important;
    letter-spacing: .5px;
}

.reg-panel .panel-title {
    font-size: 20px;
    font-weight: 700;
}

.form-control {
    border-radius: 10px !important;
    padding: 10px 14px !important;
    font-size: 14px;
    border: 1px solid #c7d3e0 !important;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.07);
}

.form-control:focus {
    border-color: #0077cc !important;
    box-shadow: 0 0 4px rgba(0,119,204,0.45);
}

.premium-submit {
    background: #28c76f !important;
    border: none !important;
    font-weight: 700 !important;
    padding: 10px 20px !important;
    border-radius: 10px !important;
    font-size: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.premium-submit:hover {
    background: #22b463 !important;
}

.panel-danger {
    border-radius: 12px !important;
    overflow: hidden;
}

.panel-danger .panel-heading {
    background: #d9534f !important;
    color: white !important;
}

.alert-success {
    border-radius: 10px !important;
    padding: 12px 16px !important;
    font-size: 15px;
}

.alert-info {
    border-radius: 12px !important;
    padding: 14px !important;
}

.premium-checkbox {
    margin-top: 10px;
    font-size: 14px;
}

.premium-checkbox input {
    margin-right: 6px;
}

.req-info li {
    padding: 3px 0;
}
</style>

<div class="panel panel-default reg-panel">

    <div class="panel-heading">
        <h3 class="panel-title">{$pagename}</h3>
    </div>

    <div class="panel-body">

        {if $sent}
            {if count($error) > 0}
                <div class="panel panel-danger">
                    <div class="panel-heading">
                        <h3 class="panel-title">There were errors during the registration process</h3>
                    </div>

                    <div class="panel-body">
                        <ol>
                            {foreach item=text from=$error}
                                <li>{$text}</li>
                            {/foreach}
                        </ol>
                    </div>
                </div>
            {else}
                <div class="alert alert-success">
                    {if $activation}
                        Your account <strong>{$login}</strong> has been created!  
                        Please check your email to activate your account.
                    {else}
                        Your account <strong>{$login}</strong> has been created!  
                        You can now <strong><a href="index.php?act=login&login={$login}">login</a></strong>.
                    {/if}
                </div>
            {/if}
        {/if}

        <form method="POST" action="{$base_url}index.php?act=register">
            <input type="hidden" name="form" />

            <div class="form-group">
                <label for="login">Username</label>
                <input type="text" class="form-control" id="login" name="login" 
                       value="{$login|default:''|escape}" />
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" />
            </div>

            <div class="form-group">
                <label for="repassword">Confirm password</label>
                <input type="password" class="form-control" id="repassword" name="repassword" />
            </div>

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="text" class="form-control" id="email" name="email" 
                       value="{$email|default:''|escape}" />
            </div>

            <div class="premium-checkbox">
                <label>
                    <input type="checkbox" name="agreed" />
                    I accept <a href="{$base_url}index.php?act=rules">the server rules</a>
                </label>
            </div>

            <div class="form-group" style="margin-top:15px;">
                <div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-success premium-submit" value="Create my account" />
            </div>
        </form>

        <div class="alert alert-info">
            <ul class="req-info">
                <li>Username and Password must be <strong>5-20</strong> characters;</li>
                <li>Allowed characters: <strong>a-z A-Z 0-9</strong>;</li>
                <li>Login is <strong>not case-sensitive</strong>;</li>
                <li>Password <strong>is case-sensitive</strong>;</li>
                <li>You may register up to <strong>{$max_email}</strong> accounts per email;</li>
                {if $activation}
                    <li>Email verification is required to activate your account;</li>
                {/if}
                <li>Email is required to <strong>recover your account</strong>.</li>
            </ul>
        </div>

    </div>
</div>

{include file='file:core/footer.tpl'}
