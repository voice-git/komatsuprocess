const gulp = require('gulp');
const sass = require('gulp-sass');
const plumber = require('gulp-plumber');
const autoprefixer = require('gulp-autoprefixer');
const webserver = require('gulp-webserver');

gulp.task('scss', () => {
    return gulp.watch('./scss/*.scss', () => {
        return gulp.src('./scss/*.scss')
            .pipe(plumber())
            .pipe(sass({ outputStyle: 'expanded' })) // 通常:expanded, 圧縮:compressed
            .pipe(autoprefixer())
            .pipe(gulp.dest('./css'));
    });
});

gulp.task('webserver', () => {
    return gulp.src('./')
        .pipe(webserver({
            host: 'localhost',
            port: 8080,
            livereload: true
        }))
});

gulp.task('default',
    gulp.series(
        gulp.parallel('scss', 'webserver'),
    )
);