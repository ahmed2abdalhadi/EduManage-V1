




  @if(@isset($data) and !@empty($data) and @count($data)>0)
                <table  id="example2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>اسم الكورس  </th>
                      <th> الهاتف </th>
                      <th> العنوان </th>
                      <th> صورة  </th>
                      <th> رقم الهوية  </th>
                      <th> ملاحظة  </th>
                      <th> المدينة:ID </th>

                      <th>حالة التفعيل </th>
                      <th>تارخ الاضافة </th>
                      <th>تاريح التحديث</th>
                      <th>-</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ( $data as $info )

                    <tr>
                      <td>{{ $info->name}}</td>
                      <td>{{ $info->phones}}</td>
                      <td>{{ $info->address}}</td>
                      <td><img src="{{asset('uploads/' .$info->image) }}" alt="" style="width:70px; height:70px;"></td>
                      <td>{{ $info->nationalID}}</td>
                      <td>{{ $info->notes}}</td>
                      <td>{{ $info->country_id}}</td>


                      <td>@if($info->active==1) مفعل  @else معطل @endif</td>
                      <td>{{ $info->created_at}}</td>
                      <td>{{ $info->updated_at}}</td>
                      <td style="width:17%;">
                        <a href="{{ route('students.edit',$info->id) }}" class="button" style="background-color:green;color: white; padding: 10px;margin: 2px; ">تعديل </a>
                        <br><br>

                        <a href="{{ route('students.destroy',$info->id) }}" class="button" style="background-color:red;color: white; padding: 10px;margin: 2px; ">حذف  </a>
                      </td>


                    </tr>

               @endforeach

                  </tbody>
                </table>


                     {{-- // paginate 77 --}}
                  <div class="col-md-12" id="ajax_pagination_in_search">
                        <br>
                        {{ $data->links('pagination::bootstrap-4') }}
                    </div>



                 @else
                 <p style="text-align: center;color: brown;margin-top: 10px;">عفوا لا توجد بيانات لعرضها </p>
                @endif


