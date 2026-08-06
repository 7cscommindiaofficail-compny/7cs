
    <div class="right-blog pl-160">
            <div class="blog-search mb-40">
                    <form class="search-form position-relative d-flex align-items-center">
                            <a href="#"><img src="images/icon/search-02.svg" alt=""></a>
                            <input type="text" id="searchInput" placeholder="Search"/>

                    </form>
                    <div id="searchResults"></div>

            </div>
            <div class="blog-categ mb-30">
                    <h6 class="h6 fw-700 mb-30">Categories:</h6>
                    <ul>
                            <li class="d-flex align-items-center justify-content-between"><span class="">Technology</span><span>(3)</span></li>
                            <li class="d-flex align-items-center justify-content-between"><span class="">Digital</span><span>(7)</span></li>
                            <li class="d-flex align-items-center justify-content-between"><span class="">Marketing</span><span>(6)</span></li>
                            <li class="d-flex align-items-center justify-content-between"><span class="">Personal</span><span>(4)</span></li>
                    </ul>
            </div>
            <div class="blog-post mb-40">
                    <h6 class="h6 fw-700">Latest Post:</h6>
                    <?php
                        include_once "../conn.php";
                        $ss = "SELECT * FROM blogsection ORDER BY id DESC LIMIT 5";
                        $rr=mysqli_query($conn,$ss);
                        while($rowss=mysqli_fetch_array($rr))
                        {
                            ?>
                            <div class="post-one mb-30 d-flex align-items-center">
                            <div class="">
                                <img src="https://7cscommunication.com/blog/<?php echo $rowss["image"]; ?>" alt="" style="width: 123px;height: 75px;"> 
                            </div>
                            <div class="">
                                <p class="mb-10"><?php echo $rowss["date"]; ?></p>
                                <h6 class=""><a href="<?php echo $rowss["slug"]; ?>"><?php echo $rowss["title"]; ?></a></h6>
                            </div>
                    </div>
                            <?php
                        }

                    ?>


            </div>

    </div>


<script>
    $(document).ready(function(){
        $('#searchInput').keyup(function(){
            var query = $(this).val();
            if(query !== ""){
                $.ajax({
                    url: "search-data.php",
                    method: "POST",
                    data: {title: query},
                    success: function(data){
                        $('#searchResults').html(data);
                    }
                });
            } else {
                $('#searchResults').html('');
            }
        });
    });
</script>