<div class="wizard-container mb-4">



    <div class="wizard-step {{ request()->routeIs('task.index') ? 'active' : '' }}">
        <a href="{{ route('task.index') }}">
            <span class="step-number">1</span> Task
        </a>
    </div>

    <div class="wizard-step {{ request()->routeIs('sprints.index') ? 'active' : '' }}">
        <a href="{{ route('sprints.index') }}">
            <span class="step-number">2</span> Inisiatif
        </a>
    </div>

    <div class="wizard-step {{ request()->routeIs('sprints.gantt') ? 'active' : '' }}">
        <a href="{{ route('sprints.gantt') }}">
            <span class="step-number">3</span> Sprint
        </a>
    </div>

</div>

<style>
.wizard-container {
    display: flex;
    width: 100%;
    font-size: 14px;
    font-weight: 500;
}

.wizard-step {
    position: relative;
    flex: 1;
    background: #dee2e6;
    color: #495057;
    text-align: center;
    padding: 12px 20px 12px 35px;
    transition: 0.3s;
}

.wizard-step:first-child {
    border-radius: 5px 0 0 5px;
    padding-left: 20px;
}

.wizard-step:last-child {
    border-radius: 0 5px 5px 0;
}

.wizard-step a {
    color: inherit;
    text-decoration: none;
    display: block;
}

.wizard-step .step-number {
    font-weight: bold;
    margin-right: 6px;
}

.wizard-step.active {
    background: #0d6efd;
    color: #fff;
}

/* segitiga panah kanan */
.wizard-step::after {
    content: "";
    position: absolute;
    top: 0;
    right: -20px;
    width: 0;
    height: 0;
    border-top: 24px solid transparent;
    border-bottom: 24px solid transparent;
    border-left: 20px solid #dee2e6;
    z-index: 2;
}

.wizard-step.active::after {
    border-left-color: #0d6efd;
}

.wizard-step:last-child::after {
    display: none;
}

/* segitiga panah kiri agar step nyambung */
.wizard-step::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    border-top: 24px solid transparent;
    border-bottom: 24px solid transparent;
    border-left: 20px solid white;
    z-index: 1;
    margin-left: -20px;
}

.wizard-step:first-child::before {
    display: none;
}
</style>
