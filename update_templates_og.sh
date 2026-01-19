#!/bin/bash

# Script to add OG meta tags to all invitation Vue templates

TEMPLATES=(
  "ShowClassicPalace"
  "ShowSoftFloral"
  "ShowBokehLight"
  "ShowElegantCream"
  "ShowRomantic"
  "ShowLiquidGlass"
  "ShowWatercolor"
  "ShowDarkLuxury"
  "ShowArtDeco"
  "ShowBoho"
  "ShowMinimalist"
  "ShowNeon"
  "ShowOriental"
  "ShowFairytale"
  "ShowHennaBohemian"
  "ShowHennaElegant"
  "ShowHennaGlam"
  "ShowHennaModern"
  "ShowHennaSimple"
  "ShowHennaTurkish"
  "ShowBachelorChic"
  "ShowBachelorGold"
  "ShowBachelorNeon"
  "ShowBachelorPink"
  "ShowBachelorTropical"
  "ShowBachelorVintage"
)

RESOURCES_DIR="/home/hakanyazici/web/davetlink.tr/public_html/resources/js/Pages/Invitation"

for TEMPLATE in "${TEMPLATES[@]}"; do
  FILE="$RESOURCES_DIR/$TEMPLATE.vue"
  
  if [ ! -f "$FILE" ]; then
    echo "Skipping $FILE - file not found"
    continue
  fi
  
  echo "Processing $FILE..."
  
  # Check if ogMeta prop already exists
  if grep -q "ogMeta:" "$FILE"; then
    echo "  - ogMeta prop already exists, skipping"
    continue
  fi
  
  # Add ogMeta prop after attributionText (if exists) or after event prop
  if grep -q "attributionText:" "$FILE"; then
    sed -i "/attributionText:/a\    ogMeta: { type: Object, default: () => ({}) }" "$FILE"
  elif grep -q "event: Object" "$FILE"; then
    sed -i "/event: Object/a\    ogMeta: { type: Object, default: () => ({}) }," "$FILE"
  else
    echo "  - Could not find insertion point for ogMeta prop"
  fi
  
  # Replace simple Head tag with full OG meta tags
  # First create a temp file with the replacement content
  cat > /tmp/og_meta_tags.txt << 'EOF'
    <Head :title="event.title">
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" :content="ogMeta.title || event.title" />
        <meta property="og:description" :content="ogMeta.description" />
        <meta property="og:image" :content="ogMeta.image" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="630" />
        <meta property="og:url" :content="ogMeta.url" />
        <meta property="og:type" content="website" />
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="ogMeta.title || event.title" />
        <meta name="twitter:description" :content="ogMeta.description" />
        <meta name="twitter:image" :content="ogMeta.image" />
    </Head>
EOF
  
  # Check if file has simple Head tag pattern and replace it
  if grep -q '<Head :title="event.title" />' "$FILE"; then
    # Find the line number
    LINE_NUM=$(grep -n '<Head :title="event.title" />' "$FILE" | cut -d: -f1)
    # Delete that line and insert new content
    sed -i "${LINE_NUM}d" "$FILE"
    sed -i "${LINE_NUM}r /tmp/og_meta_tags.txt" "$FILE"
    echo "  - Updated Head component with OG meta tags"
  else
    echo "  - Head component not found or already updated"
  fi
  
done

rm -f /tmp/og_meta_tags.txt
echo "Done updating all templates!"
