Project Info

used the astra child theme 
Added the custom code in function.php 
created the custom post type for news
created the shortcode to display the news post

scss
folder strtucture 
wp-content/astra-child/scss
| ---- main.scss ->  Root SCSS file that imports all partials and compiles the final CSS
| ---- _variables.scss -> Contains global variables like colors, fonts, spacing, and other reusable values. 
| ---- _cards.scss -> contains all card related css
| ---- _grid.scss -> contains main grid layout related css
| ---- _singlenews.scss -> other required css

I have used the node to compile the scss
wp-content/astra-chile/css
| ---- main.css - compiled css file
| ---- main.css. map 

enqueued this file in function.php 



