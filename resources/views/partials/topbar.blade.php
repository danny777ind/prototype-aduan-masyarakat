<!-- =============== TOPBAR =============== -->
<div class="topbar">
    <div class="item-topbaar">

        <div class="menu-right">
            <div class="item"><i class="fa-solid fa-arrow-left"></i></div>
            <div class="item"><i class="fa-solid fa-house"></i></div>
            <div class="item"><i class="fa-solid fa-rotate-right"></i></div>
        </div>

        <div class="auth-info">
            <img src="https://i.pravatar.cc/40" style="border-radius:50%;" />
            <strong>{{ Auth::user()->name }}</strong>
            <button class="btn-small btn-red"><i class="fa-solid fa-right-from-bracket"></i></button>
        </div>

    </div>
</div>
