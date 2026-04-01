<div class="aiyas-card">
    <h2><?php esc_html_e('AI Event / Retreat Generator', 'ai-yoga-automation-suite'); ?></h2>
    <form id="aiyas-event-generator">
        <input type="text" name="event_name" placeholder="Event Name" required />
        <input type="text" name="duration" placeholder="Duration (e.g., 7 days)" required />
        <input type="text" name="location" placeholder="Location" required />
        <input type="text" name="price" placeholder="Price" required />
        <button type="submit" class="button button-primary">Generate Event Page</button>
    </form>
    <div id="aiyas-event-result"></div>
</div>

<div class="aiyas-card">
    <h2><?php esc_html_e('AI Blog Generator', 'ai-yoga-automation-suite'); ?></h2>
    <form id="aiyas-blog-generator">
        <input type="text" name="keyword" placeholder="Keyword (e.g., Yoga Retreat in Rishikesh)" required />
        <button type="submit" class="button button-primary">Generate Blog Draft</button>
    </form>
    <div id="aiyas-blog-result"></div>
</div>
