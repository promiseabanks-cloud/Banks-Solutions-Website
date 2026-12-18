#!/usr/bin/env bash
# Deploy the portfolio case studies + flat footer (PR #13) to LIVE bankssolution.ng on the VPS.
# Pulls every file from GitHub at a fixed commit, checks its md5, backs up what it replaces.
set -euo pipefail
SHA=e8580e40cc9ff2139c8bd4d085a87c1e08f20168
RAW=https://raw.githubusercontent.com/promiseabanks-cloud/banks-solutions-website/$SHA
WP=/home/bankssol/htdocs/bankssolution.ng
WPC=$WP/wp-content
OWN=$(stat -c %U:%G "$WPC/themes/banks")
STAMP=$(date +%Y%m%d-%H%M%S)
BK=/home/bankssol/banks-backups/$STAMP-case-studies
mkdir -p "$BK" "$WPC/themes/banks/template-parts" "$WPC/uploads/work/cases"
tar czf "$BK/before.tgz" -C "$WPC" themes/banks plugins/banks-core
echo "backup: $BK/before.tgz"
TMP=$(mktemp -d)
get() {
  local src="$1" dst="$2" sum="$3" t="$TMP/f"
  curl -fsSL --retry 3 "$RAW/$src" -o "$t"
  [ "$(md5sum "$t" | cut -d' ' -f1)" = "$sum" ] || { echo "MD5 MISMATCH $src"; exit 1; }
  mkdir -p "$(dirname "$dst")"; mv "$t" "$dst"
}
get "theme/banks/single-banks_work.php" "$WPC/themes/banks/single-banks_work.php" 522d263ef3c785e3e8634aabacce8ab5
get "theme/banks/template-parts/case-study.php" "$WPC/themes/banks/template-parts/case-study.php" 0026646d9e680961ee0d7872f9638e87
get "theme/banks/assets/case.css" "$WPC/themes/banks/assets/case.css" d04078b888adfe532b237972dcfd17bb
get "theme/banks/assets/case.js" "$WPC/themes/banks/assets/case.js" 899b42a4971082bf707b8fbdf9155d4b
get "theme/banks/assets/main.css" "$WPC/themes/banks/assets/main.css" d53f69332da5166ae01f6e4451accff6
get "theme/banks/assets/motion.js" "$WPC/themes/banks/assets/motion.js" c1de689ab5cea33577e8d3bbcdb973ab
get "theme/banks/footer.php" "$WPC/themes/banks/footer.php" c26ef03fcd54a518998cddce771e872f
get "plugins/banks-core/includes/case-studies.php" "$WPC/plugins/banks-core/includes/case-studies.php" 0eb6a7deb27ea6403c76c24170fc3544
get "work-media/cases/1904solutions/d1.webp" "$WPC/uploads/work/cases/1904solutions/d1.webp" 4cf5f4bb4b2436a2bd8c99db1165de90
get "work-media/cases/1904solutions/d2.webp" "$WPC/uploads/work/cases/1904solutions/d2.webp" 578cf65f66429b7787418e85d4587266
get "work-media/cases/1904solutions/d3.webp" "$WPC/uploads/work/cases/1904solutions/d3.webp" 0ad37a593db894892bc85c39c97018e0
get "work-media/cases/1904solutions/d4.webp" "$WPC/uploads/work/cases/1904solutions/d4.webp" f98c43b5638174f5d75940f9b52d481a
get "work-media/cases/1904solutions/d5.webp" "$WPC/uploads/work/cases/1904solutions/d5.webp" d67173ded080ed278691664c7729a706
get "work-media/cases/1904solutions/d6.webp" "$WPC/uploads/work/cases/1904solutions/d6.webp" cccd5f3a9ad2ede2e569690f86771892
get "work-media/cases/1904solutions/p1.webp" "$WPC/uploads/work/cases/1904solutions/p1.webp" 187d3143548d5cc4be71f13a6464fb75
get "work-media/cases/1904solutions/p2.webp" "$WPC/uploads/work/cases/1904solutions/p2.webp" 2d416c36cfeab3c2636559ed0b8a3b77
get "work-media/cases/1904solutions/p3.webp" "$WPC/uploads/work/cases/1904solutions/p3.webp" e650d3f15c1a3c035a3a15a6c4867d72
get "work-media/cases/bimbomesele/d1.webp" "$WPC/uploads/work/cases/bimbomesele/d1.webp" 368ba48cbce9485f821c9ee0215dc469
get "work-media/cases/bimbomesele/d2.webp" "$WPC/uploads/work/cases/bimbomesele/d2.webp" d4d39dc9b032f87683b56a57a70dce8a
get "work-media/cases/bimbomesele/d3.webp" "$WPC/uploads/work/cases/bimbomesele/d3.webp" e451f9f810bcd833a04a279b5262238f
get "work-media/cases/bimbomesele/d4.webp" "$WPC/uploads/work/cases/bimbomesele/d4.webp" fb343e1c382e6e96f22afe1fc7693689
get "work-media/cases/bimbomesele/d5.webp" "$WPC/uploads/work/cases/bimbomesele/d5.webp" 2e6e9f3c05d693d6d3dd1051aa0289bd
get "work-media/cases/bimbomesele/d6.webp" "$WPC/uploads/work/cases/bimbomesele/d6.webp" 62135088ab113e9dd9d2b84fec72d03d
get "work-media/cases/bimbomesele/p1.webp" "$WPC/uploads/work/cases/bimbomesele/p1.webp" 91b5ecde504a4340300ecd74257c208a
get "work-media/cases/bimbomesele/p2.webp" "$WPC/uploads/work/cases/bimbomesele/p2.webp" 4025055d4d819ccad47b968c3b8e6a0e
get "work-media/cases/bimbomesele/p3.webp" "$WPC/uploads/work/cases/bimbomesele/p3.webp" 4b335709d97e500b7398a36d811aa140
get "work-media/cases/kuupsy/d1.webp" "$WPC/uploads/work/cases/kuupsy/d1.webp" 7e658f2340b4f9425bfeebfe80f75e61
get "work-media/cases/kuupsy/d2.webp" "$WPC/uploads/work/cases/kuupsy/d2.webp" a5c61f9e2382f9857bd31b08cde80c9b
get "work-media/cases/kuupsy/d3.webp" "$WPC/uploads/work/cases/kuupsy/d3.webp" d6a64aaf4cfbc6b707645d647bb2d0c5
get "work-media/cases/kuupsy/d4.webp" "$WPC/uploads/work/cases/kuupsy/d4.webp" a3223e8ba906ba392c6008d7d23f0de1
get "work-media/cases/kuupsy/d5.webp" "$WPC/uploads/work/cases/kuupsy/d5.webp" 5e81cecec27be6a20dc6ac30254e6bed
get "work-media/cases/kuupsy/d6.webp" "$WPC/uploads/work/cases/kuupsy/d6.webp" 19b021268441b5ae43b5095a1be06880
get "work-media/cases/kuupsy/p1.webp" "$WPC/uploads/work/cases/kuupsy/p1.webp" ca8005fcb69d3ab4eb22b2c774155524
get "work-media/cases/kuupsy/p2.webp" "$WPC/uploads/work/cases/kuupsy/p2.webp" 143557f1c2fe4c86fd763f0eaa3e2cc3
get "work-media/cases/kuupsy/p3.webp" "$WPC/uploads/work/cases/kuupsy/p3.webp" f845f90c0d78aabb573e32f32df92b53
get "work-media/cases/peakstonelaw/d1.webp" "$WPC/uploads/work/cases/peakstonelaw/d1.webp" 3063b57e3274e9ba5496f56973e4ffbb
get "work-media/cases/peakstonelaw/d2.webp" "$WPC/uploads/work/cases/peakstonelaw/d2.webp" fff79bd66a58f75c9d5ea21dfd9ea97f
get "work-media/cases/peakstonelaw/d3.webp" "$WPC/uploads/work/cases/peakstonelaw/d3.webp" 7179676bb3a164b8d273d13d71ac74f8
get "work-media/cases/peakstonelaw/d4.webp" "$WPC/uploads/work/cases/peakstonelaw/d4.webp" daef5d34e72f9a645bab4c0d72080236
get "work-media/cases/peakstonelaw/d5.webp" "$WPC/uploads/work/cases/peakstonelaw/d5.webp" efd621cd9db7730db3cb70442b5ac6cc
get "work-media/cases/peakstonelaw/p1.webp" "$WPC/uploads/work/cases/peakstonelaw/p1.webp" 28397db38e4d66264284cca2e194c289
get "work-media/cases/peakstonelaw/p2.webp" "$WPC/uploads/work/cases/peakstonelaw/p2.webp" a11abee58ff2102e1bce4f5f9b6fda29
get "work-media/cases/peakstonelaw/p3.webp" "$WPC/uploads/work/cases/peakstonelaw/p3.webp" 6b70ddce98bf1c54d2bcb8fc2c5ac727
get "work-media/videos/1904solutions-desktop-poster-v2.jpg" "$WPC/uploads/work/1904solutions-desktop-poster-v2.jpg" 752e0de7381a3189e22eadafd598fc0a
get "work-media/videos/1904solutions-desktop-v2.mp4" "$WPC/uploads/work/1904solutions-desktop-v2.mp4" 9c9cc7ee9d71a61ffbad57bf05271487
get "work-media/videos/1904solutions-phone-poster-v2.jpg" "$WPC/uploads/work/1904solutions-phone-poster-v2.jpg" 0e074045d0902b48d4188c1e7645fb4d
get "work-media/videos/1904solutions-phone-v2.mp4" "$WPC/uploads/work/1904solutions-phone-v2.mp4" f5cb77e62ed1c8cf93a02f07b82faf99
get "work-media/videos/kuupsy-desktop-poster-v2.jpg" "$WPC/uploads/work/kuupsy-desktop-poster-v2.jpg" 464374ec975343aba6a41242683c79ff
get "work-media/videos/kuupsy-desktop-v2.mp4" "$WPC/uploads/work/kuupsy-desktop-v2.mp4" 9b2b2f39bb81073314790d7521ea3ee0
get "work-media/videos/kuupsy-phone-poster-v2.jpg" "$WPC/uploads/work/kuupsy-phone-poster-v2.jpg" 8f37c97c4c4c19bc6ee3c2288122bf50
get "work-media/videos/kuupsy-phone-v2.mp4" "$WPC/uploads/work/kuupsy-phone-v2.mp4" 8d48155ef99e6b93707dd9853ffe499f
# Version bump so browsers and Cloudflare fetch the new CSS/JS
sed -i "s/define( 'BANKS_VERSION', '[0-9.]*' )/define( 'BANKS_VERSION', '0.17.2' )/" "$WPC/themes/banks/functions.php"
sed -i "s/^Version: .*/Version: 0.17.2/" "$WPC/themes/banks/style.css"
# Load the case studies in Banks Core
grep -q "includes/case-studies.php" "$WPC/plugins/banks-core/banks-core.php" || sed -i "s#^require BANKS_CORE_DIR . 'includes/work.php';#&\nrequire BANKS_CORE_DIR . 'includes/case-studies.php';#" "$WPC/plugins/banks-core/banks-core.php"
grep -n "case-studies.php\|BANKS_VERSION'" "$WPC/plugins/banks-core/banks-core.php" "$WPC/themes/banks/functions.php" | head -3
chown -R "$OWN" "$WPC/themes/banks" "$WPC/plugins/banks-core" "$WPC/uploads/work"
for f in "$WPC/themes/banks/single-banks_work.php" "$WPC/themes/banks/template-parts/case-study.php" "$WPC/themes/banks/footer.php" "$WPC/plugins/banks-core/includes/case-studies.php" "$WPC/plugins/banks-core/banks-core.php" "$WPC/themes/banks/functions.php"; do php -l "$f" >/dev/null || { echo "PHP ERROR in $f, restoring"; tar xzf "$BK/before.tgz" -C "$WPC"; exit 1; }; done
# Point the 1904 and Kuupsy projects at the fresh recordings; fill in places we know
command -v wp >/dev/null && sudo -u "${OWN%%:*}" wp --path="$WP" eval '
$u = trailingslashit( wp_upload_dir()["baseurl"] ) . "work/";
foreach ( get_posts( array( "post_type" => "banks_work", "numberposts" => 60, "post_status" => "any" ) ) as $p ) {
  $m = (array) get_post_meta( $p->ID, "_banks_work", true );
  $h = isset( $m["url"] ) ? preg_replace( "/^www\./", "", (string) wp_parse_url( $m["url"], PHP_URL_HOST ) ) : "";
  $k = array( "1904solutions.com" => "1904solutions", "kuupsy.com" => "kuupsy" );
  if ( isset( $k[ $h ] ) ) {
    $m["video"] = $u . $k[ $h ] . "-desktop-v2.mp4"; $m["poster"] = $u . $k[ $h ] . "-desktop-poster-v2.jpg";
    $m["video_phone"] = $u . $k[ $h ] . "-phone-v2.mp4"; $m["poster_phone"] = $u . $k[ $h ] . "-phone-poster-v2.jpg";
  }
  if ( "1904solutions.com" === $h && empty( $m["place"] ) ) { $m["place"] = "Lagos, Nigeria"; }
  if ( "peakstonelaw.ca" === $h && empty( $m["place"] ) ) { $m["place"] = "Calgary, Canada"; }
  update_post_meta( $p->ID, "_banks_work", $m );
  echo $p->ID . " " . $h . " " . get_permalink( $p ) . "\n";
}
echo function_exists( "banks_core_case_study" ) ? "case studies loaded\n" : "CASE STUDIES NOT LOADED\n";
'
# Clear the Nginx page cache so visitors get the new pages
for d in $(grep -rhoE "fastcgi_cache_path\s+[^ ;]+" /etc/nginx 2>/dev/null | awk '{print $2}' | sort -u); do [ -d "$d" ] && find "$d" -mindepth 1 -delete && echo "cleared $d"; done
rm -rf "$TMP"
echo "DONE. Rollback: tar xzf $BK/before.tgz -C $WPC"
