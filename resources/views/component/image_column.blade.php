<style>
    .image-container {
        /* background: #6b6b6b38; */
    }

    .image {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        margin: auto;
    }

</style>

<div class="d-flex justify-content-center align-items-center image-container">
    <div style='height: 110px; width: 110px; position: relative'>
        <img src="{{ $image }}" class="image" alt="" srcset="">
    </div>
</div>
