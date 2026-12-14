<x-core::layouts.admin :title="__('News')">
    <item-list
        url-base="/api/news"
        fields="id,image_id,date,status,title"
        table="news"
        title="news"
        include="image"
        :exportable="true"
        :duplicable="false"
        :searchable="['title']"
        :sorting="['-date']"
    >
        <template #top-buttons v-if="$can('create news')">
            <x-core::create-button :url="route('admin::create-news')" :label="__('Create news')" />
        </template>

        <template #columns="{ sortArray }">
            <item-list-column-header
                name="checkbox"
                v-if="$can('update news')||$can('delete news')"
            ></item-list-column-header>
            <item-list-column-header
                name="status_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Status')"
            ></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header
                name="date"
                sortable
                :sort-array="sortArray"
                :label="$t('Date')"
            ></item-list-column-header>
            <item-list-column-header
                name="title_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Title')"
            ></item-list-column-header>
        </template>

        <template #table-row="{ model, checkedModels, loading, toggleStatus }">
            <td class="checkbox" v-if="$can('update news')||$can('delete news')">
                <item-list-checkbox
                    :model="model"
                    :checked-models-prop="checkedModels"
                    :loading="loading"
                ></item-list-checkbox>
            </td>
            <td>
                <item-list-status-button :model="model"></item-list-status-button>
            </td>
            <td><img v-if="model.image_id" :src="model.thumb" alt="" height="27" /></td>
            <td>@{{ formatDate(model.date) }}</td>
            <td>
                <item-list-edit-link
                    :url="'/admin/news/' + model.id + '/edit'"
                    :enabled="$can('update news')"
                    :label="model.title_translated"
                ></item-list-edit-link>
            </td>
        </template>
    </item-list>
</x-core::layouts.admin>
